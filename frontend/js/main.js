// basic client-side router to load view files
document.addEventListener("DOMContentLoaded", () => {
  const app = document.getElementById("app");

  async function loadPage(page) {
    try {
      const res = await fetch(`views/${page}.html`);
      if (!res.ok) throw new Error("Page not found");
      const html = await res.text();
      app.innerHTML = html;
      window.scrollTo(0,0);
    } catch (err) {
      app.innerHTML = `<section class="p-4"><h3>Page not found</h3></section>`;
    }
  }

  function route() {
    const page = location.hash.replace('#','') || 'overview';
    loadPage(page);
  }

  window.addEventListener('hashchange', route);
  route();
});
