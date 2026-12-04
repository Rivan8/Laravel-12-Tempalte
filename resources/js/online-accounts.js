import Alpine from 'alpinejs';

export function startOnlineAccounts(trackPresence) {
    Alpine.data('onlineAccounts', () => ({
        search: '',
        snapshot: null,
        failed: false,
        now: 0,

        init() {
            let receivedAt = 0;
            const updateClock = () => {
                if (this.snapshot && document.visibilityState === 'visible') {
                    this.now = this.snapshot.now + Math.floor((Date.now() - receivedAt) / 1000);
                }
            };
            setInterval(updateClock, 1000);
            document.addEventListener('visibilitychange', updateClock);
            trackPresence(this.$root.dataset.onlineUsers, snapshot => {
                receivedAt = Date.now();
                this.snapshot = snapshot;
                this.failed = !snapshot;
                updateClock();
            });
        },

        get users() {
            return this.snapshot?.users.filter(user => this.now - user.last_seen < this.snapshot.ttl) ?? [];
        },
        get matches() {
            const query = this.search.trim().toLocaleLowerCase('id');
            return this.users.filter(user => user.name.toLocaleLowerCase('id').includes(query));
        },
        get countLabel() {
            if (this.failed) return 'Belum dapat diperbarui';
            return this.snapshot ? this.users.length + ' akun' : 'Memuat…';
        },
        get message() {
            if (this.failed) return 'Koneksi terputus. Daftar akan diperiksa kembali secara otomatis.';
            if (!this.snapshot) return 'Memuat daftar akun…';
            if (!this.users.length) return 'Belum ada akun online.';
            return this.matches.length ? '' : 'Nama tidak ditemukan.';
        },
        lastSeenLabel(user) {
            const seconds = Math.max(0, this.now - user.last_seen);
            return seconds < 5 ? 'Baru saja' : seconds + ' detik lalu';
        },
    }));
    Alpine.start();
}
