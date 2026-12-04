import { Link } from '@inertiajs/react';
import { useState } from 'react';
import Seo from '../../Components/Seo';

export default function Show({ post: b }) {
    const [copied, setCopied] = useState(false);

    const copy = async () => {
        try {
            await navigator.clipboard.writeText(window.location.href);
            setCopied(true);
            setTimeout(() => setCopied(false), 2000);
        } catch {
            /* clipboard tidak tersedia */
        }
    };

    return (
        <article className="pt-10 max-w-2xl mx-auto">
            <Seo title={b.seo.title} description={b.seo.description} image={b.seo.image} type="article" />

            <Link href="/blog" className="font-display font-bold text-orchid">‹ Semua tulisan</Link>
            <h1 className="font-display font-extrabold text-4xl text-rose mt-4">{b.title}</h1>
            <p className="mt-2 opacity-70">{b.date} · {b.minutes} menit baca</p>

            {b.cover && <img src={b.cover} alt="" className="mt-6 w-full aspect-[16/9] object-cover" />}

            <div className="rich mt-8 text-lg leading-relaxed" dangerouslySetInnerHTML={{ __html: b.body }} />

            <button type="button" onClick={copy} className="chip mt-10">
                {copied ? 'Tautan disalin ✓' : 'Salin tautan'}
            </button>
        </article>
    );
}
