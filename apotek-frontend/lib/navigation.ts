export type NavigationItem = {
  label: string;
  href: string;
  icon:
    | "dashboard"
    | "medicine"
    | "category"
    | "batch"
    | "users"
    | "cart"
    | "report";
  permission?: string;
};

export const navigationItems: NavigationItem[] = [
  { label: "Dashboard", href: "/dashboard", icon: "dashboard" },
  { label: "Manajemen Produk", href: "/obat", icon: "medicine" },
  { label: "Kategori Produk", href: "/kategori", icon: "category" },
  { label: "Batch Obat", href: "/batch-obat", icon: "batch", permission: "obat.kelola" },
  { label: "Manajemen User", href: "/users", icon: "users", permission: "user.kelola" },
  { label: "Transaksi", href: "/transaksi", icon: "cart" },
  { label: "Laporan", href: "/laporan", icon: "report" },
];
