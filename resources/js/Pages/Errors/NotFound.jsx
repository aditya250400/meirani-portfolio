import { Link } from '@inertiajs/react';
import Seo from '../../Components/Seo';

export default function NotFound() {
    return (
        <section className="pt-24 text-center">
            <Seo title="Tidak ditemukan" />
            <h1 className="font-display font-extrabold text-5xl text-rose">Halaman tidak ditemukan</h1>
            <p className="mt-4">Alamat ini tidak ada. Coba kembali ke beranda.</p>
            <Link href="/" className="inline-block mt-6 bg-orchid text-white font-display font-extrabold px-6 py-3">
                Ke beranda
            </Link>
        </section>
    );
}
