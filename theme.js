(function () {
  var saved = null;
  try { saved = localStorage.getItem('theme'); } catch (e) {}
  if (saved === 'dark') {
    document.documentElement.classList.add('dark');
  }

  document.addEventListener('DOMContentLoaded', function () {
    var btn = document.createElement('button');
    btn.id = 'theme-toggle';
    btn.type = 'button';
    btn.title = 'Switch light/dark mode';

    function label() {
      btn.textContent = document.documentElement.classList.contains('dark') ? '☀️' : '🌙';
    }
    label();

    btn.addEventListener('click', function () {
      var dark = document.documentElement.classList.toggle('dark');
      try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
      label();
    });

    document.body.appendChild(btn);
  });
})();