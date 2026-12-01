"use client";

import { useEffect, useState } from "react";
import Link from "next/link";
import { PageHeader } from "@/components/page-header";
import { PlaceholderPanel, StatusBadge } from "@/components/ui";
import { StatCard } from "@/components/stat-card";
import { DashboardData, dashboardData, JenisProduk } from "@/lib/api";

const jenisProdukLabels: Record<JenisProduk, string> = {
  obat: "Obat",
  makanan: "Makanan",
  minuman: "Minuman",
  non_obat: "Non-Obat",
};
const jenisProdukOrder: JenisProduk[] = [
  "obat",
  "makanan",
  "minuman",
  "non_obat",
];

function formatRupiah(value: number) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    maximumFractionDigits: 0,
  }).format(value);
}

export function DashboardView() {
  const [data, setData] = useState<DashboardData | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    let active = true;

    dashboardData()
      .then((res) => {
        if (!active) return;
        setData(res ?? null);
        setError("");
      })
      .catch((err) => {
        if (!active) return;
        setError(
          err instanceof Error
            ? err.message
            : "Gagal memuat data ringkasan dashboard.",
        );
      })
      .finally(() => {
        if (active) setLoading(false);
      });

    return () => {
      active = false;
    };
  }, []);

  const stats = data?.stats;
  const produkMenipis = data?.perlu_perhatian.produk_menipis ?? [];
  const produkKedaluwarsa = data?.perlu_perhatian.produk_kedaluwarsa ?? [];
  const totalPerhatian =
    (stats?.stok_menipis ?? 0) +
    (stats?.produk_kedaluwarsa_3_bulan ?? 0);
  const produkPerJenis = stats?.produk_per_jenis ?? {
    obat: 0,
    makanan: 0,
    minuman: 0,
    non_obat: 0,
  };
  const stokMinimumPerJenis = stats?.stok_minimum_per_jenis ?? {
    obat: 0,
    makanan: 0,
    minuman: 0,
    non_obat: 0,
  };
  const transaksiTerbaru = data?.transaksi_terbaru ?? [];

  return (
    <>
      <PageHeader
        eyebrow="Ringkasan hari ini"
        title="Dashboard"
        description="Pantau kondisi apotek dan pekerjaan yang perlu ditindaklanjuti."
        action="Transaksi baru"
        actionHref="/transaksi"
      />

      {error && (
        <div
          role="alert"
          className="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow-xs"
        >
          {error}
        </div>
      )}

      <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        <StatCard
          label="Total produk"
          value={loading ? "--" : String(stats?.total_produk ?? 0)}
          helper={
            loading
              ? "Memuat data backend..."
              : "Terdaftar di apotek"
          }
          tone="teal"
        />
        <StatCard
          label="Produk stok minimum"
          value={loading ? "--" : String(stats?.stok_menipis ?? 0)}
          helper={
            loading
              ? "Memeriksa stok..."
              : (stats?.stok_menipis ?? 0) > 0
                ? "Perlu segera ditambah"
                : "Semua stok aman"
          }
          tone="amber"
        />
        <StatCard
          label="Kedaluwarsa ≤ 3 bulan"
          value={loading ? "--" : String(stats?.produk_kedaluwarsa_3_bulan ?? 0)}
          helper={loading ? "Memeriksa tanggal..." : "Termasuk yang sudah kedaluwarsa"}
          tone="red"
        />
        <StatCard
          label="Transaksi hari ini"
          value={loading ? "--" : String(stats?.transaksi_hari_ini ?? 0)}
          helper={
            loading
              ? "Memuat transaksi..."
              : `${stats?.transaksi_hari_ini ?? 0} transaksi berhasil`
          }
          tone="slate"
        />
        <StatCard
          label="Penjualan hari ini"
          value={
            loading
              ? "Rp --"
              : formatRupiah(stats?.penjualan_hari_ini ?? 0)
          }
          helper={
            loading
              ? "Menghitung omzet..."
              : "Total pendapatan hari ini"
          }
          tone="red"
        />
      </div>

      <section className="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div className="mb-4">
          <h2 className="font-bold text-slate-950">Ringkasan Produk per Jenis</h2>
          <p className="mt-1 text-sm text-slate-500">
            Jumlah produk terdaftar dan stok yang perlu diperiksa.
          </p>
        </div>
        <div className="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
          {jenisProdukOrder.map((jenis) => (
            <div key={jenis} className="rounded-xl border border-slate-200 p-4">
              <p className="text-sm font-semibold text-slate-900">
                {jenisProdukLabels[jenis]}
              </p>
              <p className="mt-2 text-xl font-bold text-slate-900">
                {loading ? "--" : produkPerJenis[jenis]}
              </p>
              <p className="text-xs text-slate-500">produk terdaftar</p>
              <p className="mt-2 text-xs font-medium text-amber-700">
                {loading ? "--" : stokMinimumPerJenis[jenis]} stok minimum
              </p>
            </div>
          ))}
        </div>
      </section>

      <div className="mt-6 grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
        <section className="rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div className="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <div>
              <h2 className="font-bold text-slate-950">Perlu perhatian</h2>
              <p className="mt-1 text-sm text-slate-500">
                Stok dan tanggal kedaluwarsa produk yang perlu diperiksa.
              </p>
            </div>
            {loading ? (
              <StatusBadge label="Memuat..." tone="neutral" />
            ) : totalPerhatian > 0 ? (
              <StatusBadge
                label={`${totalPerhatian} perlu tindakan`}
                tone="warning"
              />
            ) : (
              <StatusBadge label="Semua aman" tone="success" />
            )}
          </div>

          <div className="p-5">
            {loading ? (
              <div className="py-10 text-center text-sm text-slate-400">
                Memuat data monitoring stok dan kedaluwarsa...
              </div>
            ) : totalPerhatian === 0 ? (
              <div className="rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/50 p-8 text-center">
                <div className="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-lg font-bold text-emerald-700">
                  ✓
                </div>
                <h3 className="mt-3 text-sm font-bold text-slate-900">
                  Kondisi Inventori Aman
                </h3>
                <p className="mx-auto mt-1 max-w-sm text-xs leading-5 text-slate-600">
                  Tidak ada obat dengan stok di bawah batas minimum dan tidak ada obat yang mendekati tanggal kedaluwarsa.
                </p>
              </div>
            ) : (
              <div className="space-y-4">
                {/* Daftar Stok Menipis */}
                {produkMenipis.length > 0 && (
                  <div>
                    <div className="mb-2 flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-500">
                      <span>Stok di Bawah Batas Minimum</span>
                      <Link
                        href="/obat"
                        className="font-semibold text-teal-700 hover:text-teal-800"
                      >
                        Lihat produk →
                      </Link>
                    </div>
                    <ul className="divide-y divide-slate-100 rounded-xl border border-slate-100 bg-slate-50/60">
                      {produkMenipis.map((produk) => (
                        <li
                          key={`menipis-${produk.id}`}
                          className="flex items-center justify-between gap-3 px-4 py-3"
                        >
                          <div className="min-w-0">
                            <p className="truncate text-sm font-semibold text-slate-900">
                              {produk.nama_produk}
                            </p>
                            <p className="text-xs text-slate-500">
                              {jenisProdukLabels[produk.jenis_produk]} · Kode: {produk.kode_produk} · Min. {produk.stok_minimum}{" "}
                              {produk.satuan}
                            </p>
                          </div>
                          <span
                            className={`shrink-0 rounded-full px-2.5 py-1 text-xs font-bold ${
                              produk.stok < 1
                                ? "bg-red-100 text-red-700"
                                : "bg-amber-100 text-amber-800"
                            }`}
                          >
                            Sisa {produk.stok} {produk.satuan}
                          </span>
                        </li>
                      ))}
                    </ul>
                  </div>
                )}

                {/* Daftar Mendekati Kedaluwarsa */}
                {produkKedaluwarsa.length > 0 && (
                  <div>
                    <div className="mb-2 flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-500">
                      <span>Kedaluwarsa ≤ 3 Bulan</span>
                      <Link
                        href="/obat"
                        className="font-semibold text-teal-700 hover:text-teal-800"
                      >
                        Lihat produk →
                      </Link>
                    </div>
                    <ul className="divide-y divide-slate-100 rounded-xl border border-slate-100 bg-slate-50/60">
                      {produkKedaluwarsa.map((produk) => (
                        <li
                          key={`ed-${produk.id}`}
                          className="flex items-center justify-between gap-3 px-4 py-3"
                        >
                          <div className="min-w-0">
                            <p className="truncate text-sm font-semibold text-slate-900">
                              {produk.nama_produk}
                            </p>
                            <p className="text-xs text-slate-500">
                              {jenisProdukLabels[produk.jenis_produk]} · Kode: {produk.kode_produk} · Stok {produk.stok}{" "}
                              {produk.satuan}
                            </p>
                          </div>
                          <span
                            className={`shrink-0 rounded-full px-2.5 py-1 text-xs font-bold ${
                              produk.is_expired
                                ? "bg-red-100 text-red-700"
                                : "bg-amber-100 text-amber-800"
                            }`}
                          >
                            {produk.is_expired
                              ? "Sudah Kedaluwarsa"
                              : `ED: ${produk.tanggal_kadaluarsa}`}
                          </span>
                        </li>
                      ))}
                    </ul>
                  </div>
                )}
              </div>
            )}
          </div>
        </section>

        {/* Panel 2: Transaksi Terbaru */}
        <section className="rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div className="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <div>
              <h2 className="font-bold text-slate-950">Transaksi terbaru</h2>
              <p className="mt-1 text-sm text-slate-500">
                Ringkasan penjualan terakhir.
              </p>
            </div>
            {transaksiTerbaru.length > 0 && (
              <Link
                href="/transaksi"
                className="text-xs font-bold text-teal-700 hover:text-teal-800"
              >
                Lihat transaksi →
              </Link>
            )}
          </div>

          <div className="p-5">
            {loading ? (
              <div className="py-10 text-center text-sm text-slate-400">
                Memuat riwayat transaksi terakhir...
              </div>
            ) : transaksiTerbaru.length === 0 ? (
              <PlaceholderPanel
                title="Belum ada transaksi untuk ditampilkan"
                description="Daftar transaksi akan muncul setelah ada penjualan yang diproses melalui kasir."
              />
            ) : (
              <ul className="divide-y divide-slate-100 rounded-xl border border-slate-100 bg-slate-50/60">
                {transaksiTerbaru.map((trx) => (
                  <li
                    key={trx.id}
                    className="flex items-center justify-between gap-3 px-4 py-3.5 transition hover:bg-slate-100/60"
                  >
                    <div className="min-w-0">
                      <p className="truncate font-mono text-xs font-bold text-slate-900">
                        {trx.no_faktur}
                      </p>
                      <p className="mt-0.5 text-xs text-slate-500">
                        {trx.kasir} · {trx.tanggal} · {trx.jumlah_item} item
                      </p>
                    </div>
                    <span className="shrink-0 text-sm font-extrabold text-slate-900">
                      {formatRupiah(trx.total)}
                    </span>
                  </li>
                ))}
              </ul>
            )}
          </div>
        </section>
      </div>
    </>
  );
}
