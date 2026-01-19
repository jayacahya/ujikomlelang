      <?php
        include 'connection.php';
        ?>

      <!-- Footer -->
    <!-- Footer -->
<footer class="content-footer footer bg-footer-theme border-top">
  <div class="container-xxl py-4">
    <div class="row gy-4 justify-content-between">
      



    <!-- Bottom Row -->
    <div class="d-flex flex-wrap justify-content-between align-items-center small">
      <div>
        Dibuat dengan <i class="bx bxs-heart text-danger"></i> oleh <strong>SafeZone IT</strong>
      </div>
      <div class="d-flex gap-3">
        <a href="https://themeselection.com/license/" class="footer-link" target="_blank">Lisensi</a>
        <a href="https://themeselection.com/" class="footer-link" target="_blank">Tema</a>
        <a href="https://themeselection.com/demo/sneat-bootstrap-html-admin-template/documentation/" class="footer-link" target="_blank">Dokumentasi</a>
        <a href="https://github.com/themeselection/sneat-html-admin-template-free/issues" class="footer-link" target="_blank">Customer Service</a>
      </div>
    </div>
  </div>
</footer>
<!-- / Footer -->
      <!-- / Footer -->

      <div class="content-backdrop fade"></div>
      </div>
      <!-- Content wrapper -->
      </div>
      <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
      </div>
      <!-- / Layout wrapper -->


      <!-- Core JS -->
      <!-- build:js assets/vendor/js/core.js -->
      <script src="../assets/vendor/libs/jquery/jquery.js"></script>
      <script src="../assets/vendor/libs/popper/popper.js"></script>
      <script src="../assets/vendor/js/bootstrap.js"></script>
      <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

      <script src="../assets/vendor/js/menu.js"></script>
      <!-- endbuild -->

      <!-- Vendors JS -->
      <script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>

      <!-- Main JS -->
      <script src="../assets/js/main.js"></script>

      <!-- Page JS -->
      <script src="../assets/js/dashboards-analytics.js"></script>


      <!-- Script JS -->
<script>
  const rowsPerPage = 5;
  let currentPage = 1;

  const tbody = document.getElementById("tableBody");
  const allRows = Array.from(tbody.querySelectorAll("tr"));
  let currentRows = [...allRows];
  const pagination = document.getElementById("pagination");
  const searchInput = document.getElementById("searchInput");

  function displayTable(page) {
    const start = (page - 1) * rowsPerPage;
    const end = start + rowsPerPage;

    allRows.forEach(row => row.style.display = "none");
    currentRows.slice(start, end).forEach(row => row.style.display = "");
  }

  function setupPagination() {
    const totalPages = Math.ceil(currentRows.length / rowsPerPage);
    pagination.innerHTML = "";

    if (totalPages <= 1) return;

    // === Prev Button ===
    const prev = document.createElement("li");
    prev.className = `page-item ${currentPage === 1 ? "disabled" : ""}`;
    prev.innerHTML = `<a class="page-link" href="#">«</a>`;
    prev.onclick = () => {
      if (currentPage > 1) {
        currentPage--;
        displayTable(currentPage);
        setupPagination();
      }
    };
    pagination.appendChild(prev);

    // === Dinamic Number Buttons ===
    let startPage = Math.max(1, currentPage - 2);
    let endPage = Math.min(totalPages, currentPage + 2);

    if (currentPage <= 3) {
      endPage = Math.min(5, totalPages);
    }
    if (currentPage > totalPages - 3) {
      startPage = Math.max(1, totalPages - 4);
    }

    // Dots before
    if (startPage > 1) {
      const first = document.createElement("li");
      first.className = "page-item";
      first.innerHTML = `<a class="page-link" href="#">1</a>`;
      first.onclick = () => {
        currentPage = 1;
        displayTable(currentPage);
        setupPagination();
      };
      pagination.appendChild(first);

      const dots1 = document.createElement("li");
      dots1.className = "page-item disabled";
      dots1.innerHTML = `<span class="page-link">...</span>`;
      pagination.appendChild(dots1);
    }

    // Main page numbers (5 max)
    for (let i = startPage; i <= endPage; i++) {
      const li = document.createElement("li");
      li.className = `page-item ${i === currentPage ? "active" : ""}`;
      li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
      li.onclick = () => {
        currentPage = i;
        displayTable(currentPage);
        setupPagination();
      };
      pagination.appendChild(li);
    }

    // Dots after
    if (endPage < totalPages) {
      const dots2 = document.createElement("li");
      dots2.className = "page-item disabled";
      dots2.innerHTML = `<span class="page-link">...</span>`;
      pagination.appendChild(dots2);

      const last = document.createElement("li");
      last.className = "page-item";
      last.innerHTML = `<a class="page-link" href="#">${totalPages}</a>`;
      last.onclick = () => {
        currentPage = totalPages;
        displayTable(currentPage);
        setupPagination();
      };
      pagination.appendChild(last);
    }

    // === Next Button ===
    const next = document.createElement("li");
    next.className = `page-item ${currentPage === totalPages ? "disabled" : ""}`;
    next.innerHTML = `<a class="page-link" href="#">»</a>`;
    next.onclick = () => {
      if (currentPage < totalPages) {
        currentPage++;
        displayTable(currentPage);
        setupPagination();
      }
    };
    pagination.appendChild(next);
  }

  // Search
  searchInput.addEventListener("input", function () {
    const key = this.value.toLowerCase();
    currentRows = allRows.filter(row =>
      row.innerText.toLowerCase().includes(key)
    );
    currentPage = 1;
    displayTable(currentPage);
    setupPagination();
  });

  // Start
  displayTable(currentPage);
  setupPagination();
</script>



      <!-- Place this tag in your head or just before your close body tag. -->
      <script async defer src="https://buttons.github.io/buttons.js"></script>
      </body>

      </html>