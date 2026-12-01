import type { Metadata } from "next";
import { PageHeader } from "@/components/page-header";
import { KategoriManager } from "@/components/kategori-manager";

export const metadata: Metadata = { title: "Kategori Produk" };
export default function KategoriPage() {
  return (
    <>
      <PageHeader
        eyebrow="Master data"
        title="Kategori Produk"
        description="Kelola kategori untuk membantu pencarian dan pengelompokan produk."
      />
      <KategoriManager />
    </>
  );
}
