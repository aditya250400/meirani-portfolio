export default function SectionTitle({ children, action }) {
    return (
        <div className="flex items-end justify-between mb-6">
            <h2 className="font-display font-extrabold text-3xl text-rose">{children}</h2>
            {action}
        </div>
    );
}
