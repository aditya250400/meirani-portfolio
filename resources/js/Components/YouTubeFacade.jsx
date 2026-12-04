import { useState } from 'react';

// Iframe baru dimuat setelah diklik, jadi halaman tetap ringan
export default function YouTubeFacade({ id, title }) {
    const [active, setActive] = useState(false);

    if (active) {
        return (
            <div className="aspect-video">
                <iframe
                    className="w-full h-full"
                    src={`https://www.youtube-nocookie.com/embed/${id}?autoplay=1&rel=0`}
                    title={title}
                    allow="accelerometer; autoplay; encrypted-media; picture-in-picture"
                    allowFullScreen
                />
            </div>
        );
    }

    return (
        <button type="button" onClick={() => setActive(true)} aria-label={`Putar video ${title}`}
                className="relative block w-full aspect-video overflow-hidden group">
            <img src={`https://i.ytimg.com/vi/${id}/hqdefault.jpg`} alt="" loading="lazy" className="w-full h-full object-cover" />
            <span className="absolute inset-0 grid place-items-center">
                <span className="w-16 h-16 rounded-full bg-white/80 text-orchid grid place-items-center text-2xl transition group-hover:scale-110">▶</span>
            </span>
        </button>
    );
}
