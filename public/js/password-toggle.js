/**
 * Tampilkan / sembunyikan kata sandi.
 * Pakai: <button type="button" class="pw-toggle" data-pw-toggle="id-input">
 * Hanya mengubah atribut type input; tidak menyentuh pengiriman form.
 */
(function () {
    document.querySelectorAll('[data-pw-toggle]').forEach(function (btn) {
        var input = document.getElementById(btn.getAttribute('data-pw-toggle'));
        if (!input) return;
        var icon = btn.querySelector('i');

        btn.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            btn.setAttribute('title', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            if (icon) {
                icon.classList.toggle('bi-eye', !show);
                icon.classList.toggle('bi-eye-slash', show);
            }
            input.focus();
        });
    });
})();
