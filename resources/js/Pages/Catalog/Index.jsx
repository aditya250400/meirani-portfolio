import { Link } from '@inertiajs/react';
import CatalogCard from '../../Components/CatalogCard';
import Pager from '../../Components/Pager';
import Seo from '../../Components/Seo';

export default function Index({ items, categories, active }) {
    const total = items.meta?.total ?? items.data.length;
    const activeName = categories.find((c) => c.slug === active)?.name;

    return (
        <>
            <Seo
                title={activeName ? `Catalog · ${activeName}` : 'Catalog'}
                description="Jasa filter dan lens AR, produk digital, serta produk fisik karya Meirani."
            />

            {/* Hero */}
            <section className="relative mt-8 overflow-hidden border border-orchid/30 bg-white/30 px-6 py-12 md:px-12 md:py-16">
                <div className="pointer-events-none absolute -left-16 -top-16 h-64 w-64 rounded-full bg-petal/60 blur-3xl" />
                <div className="pointer-events-none absolute -bottom-24 -right-10 h-72 w-72 rounded-full bg-lilac/60 blur-3xl" />

                <div className="relative max-w-2xl">
                    <p className="font-display text-sm font-bold uppercase tracking-widest text-orchid">Catalog</p>
                    <h1 className="mt-3 font-display text-4xl font-extrabold leading-[0.95] bg-linear-to-r from-rose to-lilac bg-clip-text text-transparent md:text-6xl">
                        Jasa &amp; produk kreatif, siap dipesan.
                    </h1>
                    <p className="mt-5 text-lg">
                        Dari filter AR custom, template digital, sampai merchandise. Pilih yang kamu butuhkan,
                        lalu pesan langsung lewat WhatsApp atau tautan toko.
                    </p>
                    <p className="mt-4 inline-block border border-orchid px-3 py-1 font-display text-sm font-bold text-orchid">
                        {total} pilihan
                    </p>
                </div>
            </section>

            {/* Filter kategori */}
            <nav className="mt-10 flex flex-wrap gap-2" aria-label="Filter kategori">
                <Link href="/catalogs" className={`chip ${!active ? 'on' : ''}`}>Semua</Link>
                {categories.map((c) => (
                    <Link
                        key={c.slug}
                        href={`/catalogs?category=${c.slug}`}
                        className={`chip ${active === c.slug ? 'on' : ''}`}
                    >
                        {c.name} <span className="opacity-70">({c.count})</span>
                    </Link>
                ))}
            </nav>

            {/* Daftar */}
            {items.data.length === 0 ? (
                <div className="mt-8 border border-dashed border-orchid/50 bg-white/30 px-6 py-16 text-center">
                    <p className="font-display text-xl font-bold text-rose">Belum ada katalog di sini</p>
                    <p className="mt-2 opacity-80">
                        {active ? 'Kategori ini belum punya item aktif.' : 'Katalog sedang disiapkan, silakan cek lagi nanti.'}
                    </p>
                    {active && (
                        <Link href="/catalogs" className="mt-5 inline-block bg-orchid px-5 py-2 font-display font-extrabold text-white">
                            Lihat semua katalog
                        </Link>
                    )}
                </div>
            ) : (
                <div className="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    {items.data.map((c) => <CatalogCard key={c.url} item={c} />)}
                </div>
            )}

            <Pager links={items.links} meta={items.meta} />
        </>
    );
}
