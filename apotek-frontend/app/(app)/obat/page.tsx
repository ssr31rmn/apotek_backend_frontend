import type { Metadata } from "next";
import { PageHeader } from "@/components/page-header";
import { ObatTable } from "@/components/obat-table";

export const metadata: Metadata = { title: "Manajemen Produk" };
export default function ObatPage() {
  return (
    <>
      <PageHeader
        eyebrow="Master data"
        title="Manajemen Produk"
        description="Kelola obat, makanan, minuman, dan produk non-obat beserta harga dan stoknya."
      />
      <ObatTable />
    </>
  );
}
