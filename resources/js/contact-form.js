// Formulir kontak tanpa backend: pesan disusun di browser lalu dibuka di aplikasi email pengunjung (mailto:).
// Pesan baru terkirim setelah pengunjung menekan kirim di aplikasi email.
export function contactForm({ to, subject = '' }) {
    return {
        form: { name: '', email: '', phone: '', subject, message: '' },

        send() {
            const { name, email, phone, subject: topic, message } = this.form;

            const lines = [`Halo, saya ${name.trim()}.`, '', message.trim(), ''];
            if (email.trim()) lines.push(`Email: ${email.trim()}`);
            if (phone.trim()) lines.push(`Telepon: ${phone.trim()}`);

            const title = topic.trim() || `Pesan dari ${name.trim()}`;

            window.location.href = `mailto:${to}?subject=${encodeURIComponent(title)}&body=${encodeURIComponent(lines.join('\n'))}`;
        },
    };
}
