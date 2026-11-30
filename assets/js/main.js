/* ==========================================================================
   GoDrive - Main JavaScript (Public & User Dashboard)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', function () {
  
  // 1. Splash Screen Timer & Fadeout
  const splashScreen = document.getElementById('splash-screen');
  if (splashScreen) {
    // Show splash for 2.5s then fade out
    setTimeout(function () {
      splashScreen.classList.add('fade-out');
      setTimeout(function () {
        splashScreen.style.display = 'none';
      }, 600);
    }, 2500);
  }

  // 2. Scroll to Top Button
  const scrollTopBtn = document.getElementById('scroll-to-top');
  if (scrollTopBtn) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 300) {
        scrollTopBtn.classList.add('visible');
      } else {
        scrollTopBtn.classList.remove('visible');
      }
    });

    scrollTopBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // 3. Dynamic Booking Price & Days Calculator
  const pickupDateInput = document.getElementById('pickup_date');
  const returnDateInput = document.getElementById('return_date');
  const driverCheckbox = document.getElementById('driver_required');

  if (pickupDateInput && returnDateInput) {
    const calculateBookingTotal = function () {
      const rentPerDay = parseFloat(document.getElementById('rent_per_day')?.value || 0);
      const securityDeposit = parseFloat(document.getElementById('security_deposit')?.value || 0);
      const driverRatePerDay = 50.00; // $50 per day for driver

      const pickupDate = new Date(pickupDateInput.value);
      const returnDate = new Date(returnDateInput.value);

      if (pickupDateInput.value && returnDateInput.value && returnDate >= pickupDate) {
        const timeDiff = returnDate.getTime() - pickupDate.getTime();
        let totalDays = Math.ceil(timeDiff / (1000 * 3600 * 24));
        if (totalDays === 0) totalDays = 1; // Minimum 1 day

        const rentAmount = totalDays * rentPerDay;
        const driverCharges = (driverCheckbox && driverCheckbox.checked) ? (totalDays * driverRatePerDay) : 0;
        const grandTotal = rentAmount + driverCharges + securityDeposit;

        // Update DOM elements if present
        if (document.getElementById('calc_days')) document.getElementById('calc_days').innerText = totalDays;
        if (document.getElementById('calc_rent')) document.getElementById('calc_rent').innerText = '$' + rentAmount.toFixed(2);
        if (document.getElementById('calc_driver')) document.getElementById('calc_driver').innerText = '$' + driverCharges.toFixed(2);
        if (document.getElementById('calc_deposit')) document.getElementById('calc_deposit').innerText = '$' + securityDeposit.toFixed(2);
        if (document.getElementById('calc_total')) document.getElementById('calc_total').innerText = '$' + grandTotal.toFixed(2);
        
        if (document.getElementById('input_total_days')) document.getElementById('input_total_days').value = totalDays;
        if (document.getElementById('input_grand_total')) document.getElementById('input_grand_total').value = grandTotal.toFixed(2);
      }
    };

    pickupDateInput.addEventListener('change', calculateBookingTotal);
    returnDateInput.addEventListener('change', calculateBookingTotal);
    if (driverCheckbox) driverCheckbox.addEventListener('change', calculateBookingTotal);
    
    // Initial run
    calculateBookingTotal();
  }

  // 4. Wishlist Toggle Button (AJAX)
  const wishlistBtns = document.querySelectorAll('.btn-wishlist-toggle');
  wishlistBtns.forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const carId = this.dataset.carId;
      const btnObj = this;

      fetch('wishlist.php?action=toggle&car_id=' + carId, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'success') {
          if (data.action === 'added') {
            btnObj.classList.add('active');
            btnObj.querySelector('i').className = 'fa-solid fa-heart text-danger';
            Swal.fire({ icon: 'success', title: 'Added to Wishlist', toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
          } else {
            btnObj.classList.remove('active');
            btnObj.querySelector('i').className = 'fa-regular fa-heart';
            Swal.fire({ icon: 'info', title: 'Removed from Wishlist', toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
          }
        } else if (data.status === 'unauthorized') {
          Swal.fire({ icon: 'warning', title: 'Login Required', text: 'Please login to save cars to your wishlist.' });
        }
      })
      .catch(err => console.error(err));
    });
  });

});
