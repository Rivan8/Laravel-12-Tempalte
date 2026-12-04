export default function loginEmail() {
    let timer;
    let revision = 0;

    return {
        found: null,
        message: '',

        update() {
            clearTimeout(timer);
            const current = ++revision;
            const input = this.$refs.email;
            const email = input.value.trim();
            this.found = null;
            this.message = email ? 'Lengkapi alamat email Anda.' : '';
            if (!email || !input.validity.valid) return;

            this.message = 'Memeriksa email…';
            timer = setTimeout(async () => {
                try {
                    const response = await fetch(this.$root.dataset.checkUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': input.form.elements._token.value,
                        },
                        body: JSON.stringify({ email }),
                    });
                    if (current !== revision) return;
                    if (response.status === 422) {
                        this.message = 'Periksa format alamat email Anda.';
                        return;
                    }
                    if (!response.ok) throw new Error();

                    const result = await response.json();
                    if (current !== revision) return;
                    this.found = result.exists;
                    this.message = this.found ? 'Email terdaftar.' : 'Email belum terdaftar.';
                } catch {
                    if (current === revision) this.message = 'Email belum dapat diperiksa. Anda tetap bisa masuk.';
                }
            }, 400);
        },
    };
}
