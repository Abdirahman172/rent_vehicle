document.addEventListener('DOMContentLoaded', function() {
    const sidebarItems = document.querySelectorAll('.sidebar li');
    const mainContent = document.getElementById('main-content');
  
    sidebarItems.forEach(item => {
      item.addEventListener('click', function() {
        const id = this.id;
  
       
         if (id === 'customer') {
          mainContent.innerHTML = `
            <h1>Customer Management System</h1>
            <form method="POST" action="customer.php" class="management-form">
              <label>Customer ID: <input type="text" name="customer_id"></label>
              <label>Customer Name: <input type="text" name="customer_name"></label>
              <label>Contact Number: <input type="text" name="contact_number"></label>
              <label>Address: <input type="text" name="address"></label>
              <div class="button-group">
                <button type="submit" name="action" value="add">Add Customer</button>
                <button type="submit" name="action" value="update">Update Customer</button>
                <button type="submit" name="action" value="delete">Delete Customer</button>
              </div>
            </form>
          `;
        } else if (id === 'rental') {
          mainContent.innerHTML = `
            <h1>Rental Management System</h1>
            <form method="POST" action="rental.php" class="management-form">
              <label>Vehicle ID: <input type="text" name="vehicle_id"></label>
              <label>Customer ID: <input type="text" name="customer_id"></label>
              <label>Booking Date: <input type="date" name="booking_date"></label>
              <label>Return Date: <input type="date" name="return_date"></label>
              <div class="button-group">
                <button type="submit" name="action" value="add">Add Rental</button>
                <button type="submit" name="action" value="update">Update Rental</button>
                <button type="submit" name="action" value="delete">Delete Rental</button>
              </div>
            </form>
          `;
        }
      });
    });
  });
  


  function showSection(sectionId) {
    // Hide all sections
    const sections = document.querySelectorAll('.content-section');
    sections.forEach(section => section.style.display = 'none');
  
    // Show the selected section
    const selectedSection = document.getElementById(sectionId);
    selectedSection.style.display = 'block';
  }
  