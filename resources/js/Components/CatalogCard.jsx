import { Link } from "@inertiajs/react";
import Picture from "./Picture";

export default function CatalogCard({ item: c }) {
    return (
        <Link
            href={c.url}
            className="group flex flex-col border border-orchid/30 bg-white/40 backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:border-orchid hover:shadow-xl hover:shadow-orchid/20"
        >
            <div className="relative overflow-hidden">
                <Picture
                    src={c.image}
                    alt={c.title}
                    label="Gambar katalog"
                    className="aspect-[4/3] w-full transition duration-500 group-hover:scale-105"
                />
                {c.category && (
                    <span className="absolute left-3 top-3 bg-white/90 px-3 py-1 font-display text-xs font-bold text-ink">
                        {c.category}
                    </span>
                )}
                {c.price_badge && (
                    <span className="absolute bottom-3 right-3 bg-ink/85 px-3 py-1 font-display text-xs font-bold text-white">
                        {c.price_badge}
                    </span>
                )}
            </div>

            <div className="flex flex-1 flex-col p-5">
                <h3 className="font-display text-xl font-bold text-rose group-hover:underline">
                    {c.title}
                </h3>
                {c.excerpt && (
                    <p className="mt-2 flex-1 text-sm line-clamp-3">
                        {c.excerpt}
                    </p>
                )}
                <div className="mt-4 flex items-center justify-between gap-3 border-t border-orchid/30 pt-3">
                    <span className="font-display font-extrabold">
                        {c.price_label}
                    </span>
                    <span
                        aria-hidden="true"
                        className="text-orchid transition group-hover:translate-x-1"
                    >
                        →
                    </span>
                </div>
            </div>
        </Link>
    );
}
