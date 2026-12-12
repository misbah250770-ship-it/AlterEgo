<x-app-layout :title="__('ui.contact_title')">
    <section class="mx-auto max-w-4xl px-4 py-14 sm:px-6 lg:px-8 space-y-8">
        <div class="glass-panel p-8">
            <h1 class="text-3xl font-extrabold">{{ __('ui.contact_title') }}</h1>
            <p class="mt-2 text-sm text-obsidian-950/70 dark:text-white/70">{{ __('ui.contact_subtitle') }}</p>
            <p class="mt-4 font-mono text-sm text-crimson-500">hello@alterego.test</p>
        </div>

        <div class="space-y-4">
            <div class="glass-card p-6">
                <h2 class="font-bold text-base">1. {{ app()->getLocale() === 'id' ? 'Apa itu Mode Alter Ego pada kuis?' : 'What is Alter Ego Mode in quizzes?' }}</h2>
                <p class="mt-2 text-sm text-obsidian-950/75 dark:text-white/70">
                    {{ app()->getLocale() === 'id' ? 'Mode Alter Ego adalah tantangan akhir modul dengan batas waktu dan standar kelulusan lebih tinggi (80%) yang memberikan 2x XP dan badge eksklusif.' : 'Alter Ego Mode is an end-of-module timed challenge with a higher passing threshold (80%) that awards 2x XP and exclusive badges.' }}
                </p>
            </div>
            <div class="glass-card p-6">
                <h2 class="font-bold text-base">2. {{ app()->getLocale() === 'id' ? 'Bagaimana cara menjadi Guru di AlterEgo?' : 'How can I become a Teacher on AlterEgo?' }}</h2>
                <p class="mt-2 text-sm text-obsidian-950/75 dark:text-white/70">
                    {{ app()->getLocale() === 'id' ? 'Pilih opsi "Ajukan jadi Guru" saat mendaftar. Admin akan meninjau dan menyetujui akun Anda melalui Panel Admin.' : 'Choose "Apply as Teacher" when registering. An Admin will review and approve your account via the Admin Panel.' }}
                </p>
            </div>
            <div class="glass-card p-6">
                <h2 class="font-bold text-base">3. {{ app()->getLocale() === 'id' ? 'Apakah sertifikat PDF tersedia otomatis?' : 'Are PDF certificates generated automatically?' }}</h2>
                <p class="mt-2 text-sm text-obsidian-950/75 dark:text-white/70">
                    {{ app()->getLocale() === 'id' ? 'Ya! Setelah progres kursus mencapai 100%, sertifikat PDF resmi lengkap dengan kode verifikasi langsung terbit di dasbor dan halaman kursus.' : 'Yes! Once course progress hits 100%, an official PDF certificate with a unique verification code is issued immediately.' }}
                </p>
            </div>
        </div>
    </section>
</x-app-layout>
