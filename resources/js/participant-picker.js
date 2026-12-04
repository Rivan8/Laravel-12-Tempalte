import Alpine from 'alpinejs';
import '../css/participant-picker.css';

Alpine.data('participantPicker', () => ({
    participants: [],
    query: '',
    open: false,
    active: -1,

    loadParticipants() {
        const select = this.$refs.select;
        this.participants = Array.from(select.options).filter(option => option.value).map(option => ({
            id: option.value,
            name: option.text,
        }));
    },

    get matches() {
        const search = this.query.trim().toLocaleLowerCase('id');
        return this.participants.filter(person => person.name.toLocaleLowerCase('id').includes(search));
    },

    search(input) {
        this.$refs.select.value = '';
        this.query = input.value;
        this.open = true;
        this.active = -1;
        input.setCustomValidity(this.query.trim() ? 'Pilih peserta dari daftar saran.' : '');
    },

    close() {
        this.open = false;
        this.active = -1;
    },

    move(step) {
        this.open = true;
        const last = this.matches.length - 1;
        if (last < 0) return;
        this.active = this.active < 0 && step < 0 ? last : Math.max(0, Math.min(last, this.active + step));
        this.$nextTick(() => document.getElementById('participant-option-' + this.active)?.scrollIntoView({ block: 'nearest' }));
    },

    choose(person) {
        this.$refs.select.value = person.id;
        this.$refs.search.value = person.name;
        this.query = '';
        this.$refs.search.setCustomValidity('');
        this.close();
        this.$refs.select.form.requestSubmit();
    },
}));

Alpine.start();
