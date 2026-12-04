import { Link } from '@inertiajs/react';

// Untuk ResourceCollection berpaginasi: { links: {prev, next}, meta: {current_page, last_page} }
export default function Pager({ links, meta }) {
    if (!meta || meta.last_page <= 1) return null;
    return (
        <nav className="mt-10 flex justify-between items-center font-display font-bold text-orchid" aria-label="Halaman">
            {links.prev ? <Link href={links.prev}>‹ Sebelumnya</Link> : <span />}
            <span className="text-sm opacity-70">{meta.current_page} / {meta.last_page}</span>
            {links.next ? <Link href={links.next}>Berikutnya ›</Link> : <span />}
        </nav>
    );
}
