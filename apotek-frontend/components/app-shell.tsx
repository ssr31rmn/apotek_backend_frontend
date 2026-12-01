"use client";

import { useEffect, useState } from "react";
import { usePathname, useRouter } from "next/navigation";
import { AuthUserProvider } from "@/components/auth-context";
import { Header } from "@/components/header";
import { Sidebar } from "@/components/sidebar";
import { ApiError, AuthUser, currentUser } from "@/lib/api";
import { navigationItems } from "@/lib/navigation";

export function AppShell({ children }: { children: React.ReactNode }) {
  const router = useRouter();
  const pathname = usePathname();
  const [sidebarOpen, setSidebarOpen] = useState(false);
  const [user, setUser] = useState<AuthUser | null>(null);
  const [authState, setAuthState] = useState<"loading" | "ready" | "error">(
    "loading",
  );
  const [authError, setAuthError] = useState("");
  const [retryKey, setRetryKey] = useState(0);

  useEffect(() => {
    let active = true;

    currentUser()
      .then((value) => {
        if (!active) return;
        if (!value) {
          throw new Error("Informasi sesi pengguna tidak tersedia.");
        }
        setUser(value);
        setAuthState("ready");
      })
      .catch((error: unknown) => {
        if (!active) return;
        if (error instanceof ApiError && error.status === 401) {
          router.replace("/login");
          return;
        }
        setAuthError(
          error instanceof Error
            ? error.message
            : "Gagal memverifikasi sesi pengguna.",
        );
        setAuthState("error");
      });

    return () => {
      active = false;
    };
  }, [retryKey, router]);

  if (authState !== "ready" || !user) {
    return (
      <div className="flex min-h-screen items-center justify-center bg-[#f5f7f8] px-5">
        {authState === "error" ? (
          <div className="max-w-md rounded-2xl border border-red-200 bg-white p-6 text-center shadow-sm">
            <p className="text-sm font-semibold text-red-800" role="alert">
              {authError}
            </p>
            <button
              type="button"
              onClick={() => {
                setAuthError("");
                setAuthState("loading");
                setRetryKey((value) => value + 1);
              }}
              className="mt-4 rounded-xl bg-teal-700 px-4 py-2 text-sm font-bold text-white hover:bg-teal-800"
            >
              Coba lagi
            </button>
          </div>
        ) : (
          <p className="text-sm font-medium text-slate-600">
            Memverifikasi sesi...
          </p>
        )}
      </div>
    );
  }

  const requiredPermission = navigationItems.find(
    (item) =>
      item.permission &&
      (pathname === item.href || pathname.startsWith(`${item.href}/`)),
  )?.permission;
  const canAccessRoute =
    !requiredPermission || user.permissions.includes(requiredPermission);

  return (
    <AuthUserProvider user={user}>
      <div className="min-h-screen bg-[#f5f7f8] text-slate-900">
        <Sidebar
          open={sidebarOpen}
          onClose={() => setSidebarOpen(false)}
          user={user}
        />
        <div className="min-h-screen lg:pl-72">
          <Header onMenuClick={() => setSidebarOpen(true)} user={user} />
          <main className="mx-auto w-full max-w-[1440px] px-5 py-7 lg:px-8 lg:py-9">
            {canAccessRoute ? (
              children
            ) : (
              <p
                className="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900"
                role="alert"
              >
                Anda tidak memiliki izin untuk membuka halaman ini.
              </p>
            )}
          </main>
        </div>
      </div>
    </AuthUserProvider>
  );
}
