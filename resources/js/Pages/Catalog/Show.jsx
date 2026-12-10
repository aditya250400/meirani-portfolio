import { Link } from "@inertiajs/react";
import CatalogCard from "../../Components/CatalogCard";
import Picture from "../../Components/Picture";
import SectionTitle from "../../Components/SectionTitle";
import Seo from "../../Components/Seo";
import SocialIcon from "@/Components/SocialIcon";

export default function Show({ item: c, cta, related }) {
    return (
        <article className="pt-10">
            <Seo
                title={c.seo.title}
                description={c.seo.description}
                image={c.seo.image}
            />

            <Link
                href="/catalogs"
                className="font-display font-bold text-orchid"
            >
                ‹ Kembali ke katalog
            </Link>

            <div className="mt-6 grid items-start gap-8 lg:grid-cols-[1.25fr_1fr] lg:gap-12">
                {/* Gambar */}
                <div className="relative">
                    <div className="pointer-events-none absolute -left-8 -top-8 h-48 w-48 rounded-full bg-petal/60 blur-3xl" />
                    <div className="pointer-events-none absolute -bottom-10 -right-6 h-56 w-56 rounded-full bg-lilac/60 blur-3xl" />
                    <div className="relative">
                        <Picture
                            src={c.image}
                            alt={c.title}
                            label="Gambar katalog"
                            className="aspect-[4/3] w-full border border-orchid/30"
                        />
                        {c.price_badge && (
                            <span className="absolute bottom-4 right-4 bg-ink/85 px-4 py-1.5 font-display text-sm font-bold text-white">
                                {c.price_badge}
                            </span>
                        )}
                    </div>
                </div>

                {/* Ringkasan + CTA */}
                <aside className="border border-orchid/30 bg-white/40 p-6 backdrop-blur-sm md:p-8 lg:sticky lg:top-24">
                    <Link
                        href={`/catalogs?category=${c.category.slug}`}
                        className="chip"
                    >
                        {c.category.name}
                    </Link>
                    <h1 className="mt-4 font-display text-3xl font-extrabold text-rose md:text-4xl">
                        {c.title}
                    </h1>
                    {c.excerpt && <p className="mt-3 text-lg">{c.excerpt}</p>}

                    <div className="mt-6 border-y border-orchid/30 py-4">
                        <p className="text-sm opacity-70">Harga</p>
                        <p className="font-display text-3xl font-extrabold">
                            {c.price_label}
                        </p>
                    </div>

                    {cta ? (
                        <a
                            href={cta.url}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="mt-6 flex items-center justify-between gap-3 bg-orchid px-6 py-4 font-display text-lg font-extrabold text-white transition hover:opacity-90"
                        >
                            <span className="flex items-center gap-3">
                                <SocialIcon
                                    name={cta.icon}
                                    className="h-6 w-6"
                                />
                                {cta.label}
                            </span>
                            <span aria-hidden="true">↗</span>
                        </a>
                    ) : (
                        <Link
                            href="/contact"
                            className="mt-6 flex items-center justify-between gap-3 border border-orchid px-6 py-4 font-display text-lg font-extrabold text-orchid"
                        >
                            <span>Hubungi lewat halaman Contact</span>
                            <span aria-hidden="true">→</span>
                        </Link>
                    )}
                </aside>
            </div>

            {/* Deskripsi lengkap (HTML sudah disanitasi di server) */}
            {c.content && (
                <section className="mt-14 max-w-3xl">
                    <h2 className="font-display text-2xl font-extrabold text-rose">
                        Detail
                    </h2>
                    <div
                        className="rich mt-4 text-lg leading-relaxed"
                        dangerouslySetInnerHTML={{ __html: c.content }}
                    />
                </section>
            )}

            {/* Info kategori */}
            <section className="mt-14 border border-orchid/30 bg-white/30 p-6 md:p-8">
                <p className="text-sm opacity-70">Kategori</p>
                <h2 className="font-display text-2xl font-extrabold text-rose">
                    {c.category.name}
                </h2>
                {c.category.description && (
                    <p className="mt-2 max-w-prose">{c.category.description}</p>
                )}
                <Link
                    href={`/catalogs?category=${c.category.slug}`}
                    className="mt-4 inline-block font-display font-bold text-orchid"
                >
                    Lihat semua di kategori ini →
                </Link>
            </section>

            {/* Terkait */}
            {related.length > 0 && (
                <section className="mt-14">
                    <SectionTitle>Katalog terkait</SectionTitle>
                    <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        {related.map((r) => (
                            <CatalogCard key={r.url} item={r} />
                        ))}
                    </div>
                </section>
            )}
        </article>
    );
}
