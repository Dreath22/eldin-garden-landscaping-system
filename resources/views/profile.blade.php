<x-app-layout title="profile">
    <header class="profile-header">
    <div class="profile-header-content">
      <div class="profile-avatar">
        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&background=random" alt="User Avatar">
      </div>
      <div class="profile-info">
        <h1>Welcome, <?php echo htmlspecialchars(explode(' ', $user['name'])[0]); ?>!</h1>
        <p>Manage your account settings and track your landscaping projects.</p>
      </div>
    </div>
  </header>

  <!-- Profile Content -->
  <main class="profile-content">
    
    <!-- Status Messages -->
    <!-- <?php  //if ($message): ?>
      <div style="padding: 1rem; border-radius: 10px; margin-bottom: 2rem; border: 1px solid; 
          <?php // echo $messageType === 'success' ? 'background: #dcfce7; color: #166534; border-color: #bbf7d0;' : 'background: #fee2e2; color: #991b1b; border-color: #fecaca;'; ?>">
          <i class="fas <?php //echo $messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i> 
          <?php //echo $message; ?>
      </div>
    <?php // endif; ?> -->

    <div class="profile-grid">
      
      <!-- Sidebar Navigation -->
      <aside >
        <div class="profile-menu profile-sidebar">
            <a href="#" class="profile-menu-item active"><i class="fas fa-user-edit"></i> Edit Profile</a>
            <a href="{{ route('contact') }}" class="profile-menu-item"><i class="fas fa-plus-circle"></i> New Request</a>
                        <a href="logout.php" class="profile-menu-item" style="color: var(--danger-red);"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
      </aside>

      <!-- Main Content Area -->
      <div class="profile-main">
        
        <!-- Account Details Form -->
        <div class="profile-card">
          <h3>Profile Information</h3>
          <form action="profile.php" method="POST">
              <div class="profile-form-grid">
                  <div class="form-group">
                      <label>Full Name</label>
                      <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['name']) ?? ''; ?>" required>
                  </div>
                  <div class="form-group">
                      <label>Email Address</label>
                      <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                  </div>
                  <div class="form-group">
                      <label>Phone Number</label>
                      <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone_number'] ?? ''); ?>">
                  </div>
                  
              </div>

              <div style="margin-top: 1.5rem; display: flex; justify-content: flex-end; align-items: center; gap: 1rem;">
                  <button type="submit" name="update_profile" class="btn btn-primary">Save</button>
              </div>
          </form>
        </div>
        <div class="profile-card">
          <h3>Update Password</h3>
          <form action="profile.php" method="POST">
              <div class="profile-form-grid">
                <div class="form-group">
                      <label for="update_current_password">Current Password</label>
                      <input type="password" id="update_current_password" name="current_password" placeholder="Current Password">
                </div>
                <div class="form-group">
                      <label for="update_new_password">New Password</label>
                      <input type="password" id="update_new_password" name="new_password" placeholder="New Password">
                </div>
                <div class="form-group">
                      <label for="update_confirm_password">Confirm Password</label>
                      <input type="password" id="update_confirm_password" name="confirm_password" placeholder="Confirm New Password">
                </div>
              </div>

              <div style="margin-top: 1.5rem; display: flex; justify-content: flex-end; align-items: center; gap: 1rem;">
                  <button type="submit" name="update_profile" class="btn btn-primary">Save</button>
              </div>
          </form>
        </div>
    </div>
  </main>
</x-app-layout>