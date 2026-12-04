// Menampilkan gambar dari server; kalau belum ada, tampil placeholder bergaris
export default function Picture({ src, alt = '', label = '', className = '' }) {
    if (!src) {
        return (
            <div className={`ph ${className}`}>
                <span>{label}</span>
            </div>
        );
    }
    return <img src={src} alt={alt} loading="lazy" className={`object-cover ${className}`} />;
}
