console.log('IMS main.js loaded');

document.addEventListener('DOMContentLoaded', () => {
  setupSidebar();
  setupFormValidation();
});

function setupSidebar() {
  const toggle = document.getElementById('sidebarToggle');
  const sidebar = document.querySelector('.sidebar');
  const content = document.querySelector('.main-content');

  function applyResponsive() {
    if (window.innerWidth > 768) {
      sidebar.classList.add('show');
      content.classList.add('sidebar-open');
    } else {
      sidebar.classList.remove('show');
      content.classList.remove('sidebar-open');
    }
  }
  applyResponsive();
  window.addEventListener('resize', applyResponsive);

  toggle?.addEventListener('click', () => {
    sidebar.classList.toggle('show');
    content.classList.toggle('sidebar-open');
  });
}

function setupFormValidation() {
  document.querySelectorAll('.needs-validation').forEach(form => {
    form.addEventListener('submit', e => {
      if (!form.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
      form.classList.add('was-validated');
    });
  });
}
