import { Link } from "@inertiajs/react";
import Seo from "../../Components/Seo";
import YouTubeFacade from "../../Components/YouTubeFacade";

export default function Show({ project: p, prev, next }) {
    const meta = [
        ["Platform", p.platform],
        ["Tahun", p.year],
        ["Peran", p.role],
        ["Tools", Array.isArray(p.tools) ? p.tools.join(", ") : p.tools],
    ].filter(([, v]) => v);

    return (
        <article className="max-w-5xl px-5 pt-10 pb-16 mx-auto">
            <Seo
                title={p.seo.title}
                description={p.seo.description}
                image={p.seo.image}
            />

            {/* Back */}
            <Link
                href="/projects"
                className="inline-flex items-center gap-2 font-bold transition-colors font-display text-orchid hover:text-rose"
            >
                <span>←</span> Semua karya
            </Link>

            {/* Project Heading */}
            <div className="mt-5">
                <h1 className="text-4xl font-extrabold leading-tight md:text-5xl font-display text-rose">
                    {p.title}
                </h1>

                {p.description && (
                    <div
                        className="max-w-3xl mt-5 text-base leading-relaxed md:text-lg rich"
                        dangerouslySetInnerHTML={{ __html: p.description }}
                    />
                )}
            </div>

            {/* Project Information */}
            {meta.length > 0 && (
                <div className="grid grid-cols-2 gap-5 p-5 mt-8 border md:grid-cols-4 rounded-2xl border-orchid/20 bg-blush/50">
                    {meta.map(([k, v]) => (
                        <div key={k}>
                            <dt className="text-xs font-bold tracking-wider uppercase text-orchid/70">
                                {k}
                            </dt>
                            <dd className="mt-1 font-bold text-rose">{v}</dd>
                        </div>
                    ))}
                </div>
            )}

            {/* Main Thumbnail */}
            {p.thumbnail && (
                <div className="mt-10 overflow-hidden border shadow-sm rounded-2xl border-orchid/20 bg-blush/30">
                    <img
                        src={p.thumbnail}
                        alt={`Thumbnail ${p.title}`}
                        className="object-cover w-full"
                        loading="eager"
                    />
                </div>
            )}

            {/* YouTube */}
            {p.youtube_id && (
                <div className="mt-10 overflow-hidden rounded-2xl">
                    <YouTubeFacade id={p.youtube_id} title={p.title} />
                </div>
            )}

            {/* Try Project */}
            {p.try_url && (
                <div className="mt-8">
                    <a
                        href={p.try_url}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="inline-flex items-center gap-2 px-6 py-3 font-extrabold text-white transition-all shadow-sm rounded-full bg-orchid font-display hover:bg-rose hover:-translate-y-0.5"
                    >
                        Coba project ini
                        <span>↗</span>
                    </a>
                </div>
            )}

            {/* Gallery */}
            {p.gallery?.length > 0 && (
                <section className="pt-10 border-t mt-14 border-orchid/20">
                    <div className="max-w-2xl">
                        <h2 className="text-2xl font-extrabold  md:text-3xl font-display text-rose">
                            Gallery & Screenshots
                        </h2>
                        <p className="mt-3 leading-relaxed text-rose/70">
                            Beberapa dokumentasi visual dari project ini, mulai
                            dari tampilan hingga detail desain.
                        </p>
                    </div>

                    <div className="grid grid-cols-1 gap-4 mt-7 sm:grid-cols-2 md:grid-cols-3">
                        {p.gallery.map((g, i) => (
                            <figure
                                key={g.url}
                                className="overflow-hidden border shadow-sm group rounded-2xl border-orchid/20 bg-blush/30"
                            >
                                <div className="overflow-hidden">
                                    <img
                                        src={g.url}
                                        alt={
                                            g.alt ||
                                            `Screenshot ${p.title} ${i + 1}`
                                        }
                                        loading="lazy"
                                        className="object-cover w-full transition-transform duration-500 aspect-[4/3] group-hover:scale-105"
                                    />
                                </div>

                                <figcaption className="px-4 py-3 text-sm font-medium text-rose/70">
                                    Screenshot {String(i + 1).padStart(2, "0")}
                                </figcaption>
                            </figure>
                        ))}
                    </div>
                </section>
            )}

            {/* Project Navigation */}
            <div className="flex items-center justify-between gap-4 pt-6 font-bold border-t mt-14 border-orchid/20 font-display text-orchid">
                <span>
                    {prev && (
                        <Link
                            href={prev.url}
                            className="transition-colors hover:text-rose"
                        >
                            ← {prev.title}
                        </Link>
                    )}
                </span>

                <span className="text-right">
                    {next && (
                        <Link
                            href={next.url}
                            className="transition-colors hover:text-rose"
                        >
                            {next.title} →
                        </Link>
                    )}
                </span>
            </div>
        </article>
    );
}
