</div>

<script>
  const mobileBtn = document.getElementById('mobile-menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');

  mobileBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
  });

  // Confirm before deleting
  function confirmDelete() {
    return confirm("Are you sure you want to delete this item?");
  }

  // Show/hide end date based on current job checkbox
  function toggleEndDate(checkbox) {
    const endDateField = document.getElementById('end_date_field');
    if (checkbox.checked) {
      endDateField.style.display = 'none';
    } else {
      endDateField.style.display = 'block';
    }
  }
</script>
</body>
</html>