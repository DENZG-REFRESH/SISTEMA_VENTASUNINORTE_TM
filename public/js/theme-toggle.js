(function () {
  var key = 'uninorte-theme';

  function applyTheme(theme) {
    document.documentElement.classList.toggle('theme-dark', theme === 'dark');
    if (document.body) document.body.classList.toggle('theme-dark', theme === 'dark');
    document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
      var icon = button.querySelector('[data-theme-icon]');
      var label = button.querySelector('[data-theme-label]');
      if (icon) icon.className = theme === 'dark' ? 'icon ion-ios-sunny-outline' : 'icon ion-ios-moon-outline';
      if (label) label.textContent = theme === 'dark' ? 'Modo claro' : 'Modo oscuro';
      button.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
      button.title = theme === 'dark' ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro';
    });
  }

  function setup() {
    var theme = localStorage.getItem(key) || 'light';
    applyTheme(theme);

    document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
      button.onclick = function (event) {
        event.preventDefault();
        var next = document.documentElement.classList.contains('theme-dark') ? 'light' : 'dark';
        localStorage.setItem(key, next);
        applyTheme(next);
      };
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setup);
  } else {
    setup();
  }
})();
