<div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 20px; background: white; font-family: Arial, sans-serif;">
  <!-- Left Section: Logo -->
  <div style="display: flex; align-items: center;">
    <img src="images/lblogo.png" alt="Logo" style="width: 40px; height: 40px; margin-right: 10px; margin-left: 40px;">
    <a href="index.php" style="text-decoration: none;">
      <span style="font-weight: bold; font-size: 20px; color: #1a1a1a;">PARCEL LOCKBOX</span>
    </a>
  </div>

  <!-- Right Section: User Avatar -->
  <div style="position: relative; margin-right: 40px;">
    <img src="images/headericon.png" alt="User" id="userAvatar" style="width: 40px; height: 40px; border-radius: 50%; cursor: pointer;">

    <!-- Dropdown Menu -->
    <div id="dropdownMenu" style="display: none; position: absolute; right: 0; top: 50px; background: white; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); min-width: 120px;">
      <a href="login_admin.php" style="display: block; padding: 10px; text-decoration: none; color: #333;">Login</a>
      <a href="logout.php" style="display: block; padding: 10px; text-decoration: none; color: #333;">Logout</a>
    </div>
  </div>
</div>

<script>
  const userAvatar = document.getElementById('userAvatar');
  const dropdownMenu = document.getElementById('dropdownMenu');

  userAvatar.addEventListener('click', () => {
    dropdownMenu.style.display = dropdownMenu.style.display === 'block' ? 'none' : 'block';
  });

  // Close dropdown when clicking outside
  document.addEventListener('click', (event) => {
    if (!userAvatar.contains(event.target) && !dropdownMenu.contains(event.target)) {
      dropdownMenu.style.display = 'none';
    }
  });
</script>
