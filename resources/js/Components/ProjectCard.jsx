import { Link } from '@inertiajs/react';
import Picture from './Picture';

export default function ProjectCard({ project: p }) {
    return (
        <Link href={p.url} className="block group">
            <Picture src={p.thumbnail} alt={p.title} label="Thumbnail proyek" className="aspect-[4/5] w-full" />
            <div className="pt-3">
                <p className="text-sm text-orchid font-bold">{[p.platform, p.year].filter(Boolean).join(' · ')}</p>
                <h3 className="font-display font-bold text-xl text-rose group-hover:underline">{p.title}</h3>
            </div>
        </Link>
    );
}
