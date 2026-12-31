  </main>

  <!-- Footer -->
  <footer id="site-footer">
    <p>Main Street, Amman, Jordan</p>
    <p>Phone: 0700000000 - Email: info@sanabel.example</p>
    <?php if (current_user() && current_user()["role"] === "admin"): ?>
      <p><a href="admin/products.php">Admin area</a></p>
    <?php endif; ?>
  </footer>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/script.js"></script>
</body>
</html>
