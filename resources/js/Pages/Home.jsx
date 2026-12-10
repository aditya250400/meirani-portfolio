import { Link, usePage } from "@inertiajs/react";
import CatalogCard from "../Components/CatalogCard";
import CtaSection from "../Components/CtaSection";
import LinkButton from "../Components/LinkButton";
import { useMusic } from "../Components/MusicContext";
import Picture from "../Components/Picture";
import PostCard from "../Components/PostCard";
import ProjectCard from "../Components/ProjectCard";
import SectionTitle from "../Components/SectionTitle";
import Seo from "../Components/Seo";

export default function Home({
    hero,
    about,
    projects,
    brands,
    links,
    posts,
    catalog,
}) {
    const { playing, toggle } = useMusic();
    const track = usePage().props.site.track;
    return (
        <>
            <Seo />

            {/* Hero */}
            <section className="grid items-center gap-10 py-12 md:grid-cols-2 md:py-20">
                <div>
                    <h1 className="font-display font-extrabold uppercase text-5xl md:text-7xl leading-[0.95] bg-linear-to-r from-rose to-lilac bg-clip-text text-transparent">
                        {hero.title}
                    </h1>
                    {hero.tagline && (
                        <p className="max-w-md mt-5 text-lg">{hero.tagline}</p>
                    )}
                    <div className="flex flex-wrap gap-3 mt-8">
                        <Link
                            href="/projects"
                            className="px-6 py-3 font-extrabold text-white bg-orchid font-display"
                        >
                            Explore my work
                        </Link>
                        {track && (
                            <button
                                type="button"
                                onClick={toggle}
                                aria-pressed={playing}
                                className="px-6 py-3 font-extrabold border border-orchid text-orchid font-display bg-white/30"
                            >
                                {playing
                                    ? "Pause musik ❚❚"
                                    : "Listen while you explore ♪"}
                            </button>
                        )}
                    </div>
                </div>

                <div className="relative w-full max-w-md mx-auto aspect-square">
                    <div className="top-0 left-0 petal bg-petal/80" />
                    <div
                        className="top-0 right-0 petal bg-petal/80"
                        style={{ animationDelay: "-.1s" }}
                    />
                    <div
                        className="bottom-0 left-0 petal bg-lilac/80"
                        style={{ animationDelay: "-.2s" }}
                    />
                    <div
                        className="bottom-0 right-0 petal bg-lilac/80"
                        style={{ animationDelay: "-.3s" }}
                    />
                    <div className="absolute inset-[26%] rounded-[30%] overflow-hidden border-4 border-white/70">
                        {hero.video ? (
                            <video
                                src={hero.video}
                                poster={hero.poster ?? undefined}
                                autoPlay
                                muted
                                loop
                                playsInline
                                preload="metadata"
                                className="object-cover w-full h-full"
                            />
                        ) : (
                            <Picture
                                src={hero.poster}
                                alt=""
                                label="Foto / video pendek"
                                className="w-full h-full"
                            />
                        )}
                    </div>
                </div>
            </section>

            {/* About + Brands */}
            <section className="mt-24 grid items-center gap-10 md:grid-cols-[1fr_1.4fr] md:gap-14">
                <Picture
                    src={about.photo}
                    alt={about.title ?? ""}
                    label="Foto Meirani"
                    className="aspect-[4/5] w-full rounded-[2rem]"
                />

                <div>
                    <span className="text-xs font-bold tracking-[0.25em] uppercase text-orchid">
                        Get to know me
                    </span>

                    <h2 className="mt-3 text-3xl font-extrabold font-display text-rose md:text-4xl">
                        {about.title}
                    </h2>

                    <p className="mt-5 text-base leading-relaxed whitespace-pre-line text-ink/80 md:text-lg">
                        {about.text}
                    </p>

                    {/* Brands */}
                    {brands.length > 0 && (
                        <div className="pt-8 mt-8 border-t border-orchid/20">
                            <div className="mb-6">
                                <h3 className="text-2xl font-extrabold md:text-3xl font-display text-rose">
                                    My Brands
                                    <span className="text-orchid">.</span>
                                </h3>

                                <p className="max-w-sm mt-2 text-sm leading-relaxed text-ink/60">
                                    Kumpulan brand yang saya bangun dengan penuh
                                    semangat, kreativitas, dan dedikasi
                                </p>
                            </div>

                            <div className="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                {brands.map((b) => {
                                    const Tag = b.url ? "a" : "div";

                                    return (
                                        <Tag
                                            key={b.id ?? b.name}
                                            {...(b.url
                                                ? {
                                                      href: b.url,
                                                      target: "_blank",
                                                      rel: "noopener noreferrer",
                                                  }
                                                : {})}
                                            className="flex items-center gap-4 p-4 transition-all duration-300 border group rounded-2xl border-orchid/20 bg-white/30 hover:-translate-y-1 hover:border-orchid/50 hover:bg-white/70 hover:shadow-lg hover:shadow-orchid/5"
                                        >
                                            <div className="flex items-center justify-center p-2 shrink-0 w-14 h-14 rounded-xl bg-white/70">
                                                {b.logo ? (
                                                    <img
                                                        src={b.logo}
                                                        alt={`${b.name} logo`}
                                                        className="object-contain w-full h-full"
                                                        loading="lazy"
                                                    />
                                                ) : (
                                                    <span className="text-lg font-bold text-orchid font-display">
                                                        {b.name?.charAt(0)}
                                                    </span>
                                                )}
                                            </div>

                                            <div className="min-w-0">
                                                <h4 className="font-bold transition-colors font-display text-rose group-hover:text-orchid">
                                                    {b.name}
                                                </h4>

                                                {b.description && (
                                                    <p className="mt-1 text-xs leading-relaxed text-ink/70 line-clamp-2">
                                                        {b.description}
                                                    </p>
                                                )}
                                            </div>

                                            {b.url && (
                                                <span className="ml-auto transition-all opacity-50 text-orchid group-hover:translate-x-1 group-hover:opacity-100">
                                                    ↗
                                                </span>
                                            )}
                                        </Tag>
                                    );
                                })}
                            </div>
                        </div>
                    )}
                </div>
            </section>

            {/* Featured catalog */}
            {catalog.length > 0 && (
                <section className="mt-24">
                    <SectionTitle
                        action={
                            <Link
                                href="/catalogs"
                                className="font-display font-bold text-orchid"
                            >
                                Lihat semua katalog
                            </Link>
                        }
                    >
                        Featured Catalog
                    </SectionTitle>
                    <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        {catalog.map((c) => (
                            <CatalogCard key={c.url} item={c} />
                        ))}
                    </div>
                </section>
            )}

            {/* Karya terbaru */}
            {projects.length > 0 && (
                <section className="mt-12">
                    <SectionTitle
                        action={
                            <Link
                                href="/projects"
                                className="font-bold font-display text-orchid"
                            >
                                Lihat semua
                            </Link>
                        }
                    >
                        Karya terbaru
                    </SectionTitle>
                    <div className="grid grid-cols-2 gap-5 md:grid-cols-3">
                        {projects.map((p) => (
                            <ProjectCard key={p.url} project={p} />
                        ))}
                    </div>
                </section>
            )}

            {/* Find me */}
            {links.length > 0 && (
                <section className="mt-24">
                    <SectionTitle>Find me</SectionTitle>
                    <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        {links.map((l) => (
                            <LinkButton
                                key={l.label}
                                label={l.label}
                                url={l.url}
                                icon={l.icon}
                            />
                        ))}
                    </div>
                </section>
            )}

            {/* Tulisan terbaru */}
            {posts.length > 0 && (
                <section className="mt-24">
                    <SectionTitle
                        action={
                            <Link
                                href="/blog"
                                className="font-bold font-display text-orchid"
                            >
                                Semua tulisan
                            </Link>
                        }
                    >
                        Tulisan terbaru
                    </SectionTitle>
                    <div className="grid gap-6 md:grid-cols-2">
                        {posts.map((b) => (
                            <PostCard key={b.url} post={b} />
                        ))}
                    </div>
                </section>
            )}

            <CtaSection />
        </>
    );
}
