import { Link } from '@inertiajs/react';
import Picture from './Picture';

export default function PostCard({ post: b }) {
    return (
        <Link href={b.url} className="flex gap-4 group border-b border-orchid/30 pb-5">
            <Picture src={b.cover} alt={b.title} label="Cover" className="w-28 h-28 shrink-0" />
            <div>
                <p className="text-sm opacity-70">{b.date} · {b.minutes} menit</p>
                <h3 className="font-display font-bold text-xl text-rose group-hover:underline">{b.title}</h3>
                {b.excerpt && <p className="mt-1">{b.excerpt}</p>}
            </div>
        </Link>
    );
}
