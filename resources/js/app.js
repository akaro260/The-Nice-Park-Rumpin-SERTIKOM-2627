

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('redeemCodePreview', () => ({
    redeemCode: '',
    loading: false,
    message: '',
    state: 'idle',
    requestVersion: 0,

    reset() {
        this.requestVersion += 1;
        this.loading = false;
        this.message = '';
        this.state = 'idle';
    },

    async preview() {
        const code = this.redeemCode.trim();
        const csrfToken = this.$el.querySelector('[name="_token"]')?.value;
        const quantity = this.$el.querySelector('[name="quantity"]')?.value;

        if (!code) {
            this.state = 'error';
            this.message = 'Masukkan kode redeem terlebih dahulu.';

            return;
        }

        if (!csrfToken) {
            this.state = 'error';
            this.message = 'Halaman ini perlu dimuat ulang sebelum kode diperiksa.';

            return;
        }

        const requestVersion = ++this.requestVersion;
        this.loading = true;
        this.message = 'Memeriksa kode redeem...';
        this.state = 'loading';

        const body = new URLSearchParams({
            _token: csrfToken,
            redeem_code: code,
        });

        if (quantity) {
            body.set('quantity', quantity);
        }

        try {
            const response = await fetch(this.$el.dataset.previewUrl, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                },
                credentials: 'same-origin',
                body,
            });
            const result = await response.json();

            if (requestVersion !== this.requestVersion) {
                return;
            }

            this.loading = false;

            if (!response.ok) {
                const validationMessage = Object.values(result.errors ?? {})
                    .flat()
                    .find((error) => typeof error === 'string');

                this.state = 'error';
                this.message = validationMessage ?? result.message ?? 'Kode redeem tidak dapat digunakan.';

                return;
            }

            const formatRupiah = (amount) => new Intl.NumberFormat('id-ID').format(amount);

            this.state = 'success';
            this.message = `Kode tersedia saat ini. Diskon Rp ${formatRupiah(result.discount_amount)}; estimasi total Rp ${formatRupiah(result.gross_amount)}. Kode diperiksa ulang saat pembayaran.`;
        } catch {
            if (requestVersion !== this.requestVersion) {
                return;
            }

            this.loading = false;
            this.state = 'error';
            this.message = 'Kode redeem belum dapat diperiksa. Coba kembali.';
        }
    },
}));

Alpine.start();
