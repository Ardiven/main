<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Tim Petra Sinergi</title>
    <meta content="" name="description">
    <meta content="" name="keywords">
    <link rel="shortcut icon" href="../images/logo white text.png">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <link rel='icon' href='images/logo.png' type='images/logo.png' sizes='16x16'>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedcolumns/3.3.1/css/fixedColumns.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/fixedcolumns/3.3.1/js/dataTables.fixedColumns.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web&display=swap" rel="stylesheet">

  <!-- <link href="assets/css/style.css" rel="stylesheet"> -->
</head>
<body class="bg-white">
<nav class="sticky top-0 z-50 bg-white shadow-md">
  <div class="mx-auto h-16 max-w-8xl px-2 sm:px-6 lg:px-8">
    <div class="relative flex h-16 items-center justify-between">
      <!-- Kiri: Logo dan Brand -->
      <div class="flex flex-1 items-center">
        <a class="flex items-center" href="index.php">
          <img src="http://localhost/tps-new/assets/img/tps.png" height="30" width="30" class="rounded" />
          <h1 class="flex items-center pl-3 font-bold text-sm sm:block">Tim Petra Sinergi</h1>
        </a>
      </div>

      <!-- Kanan: Link navigasi desktop -->
      <div class="hidden lg:flex ml-auto">
        <div class="flex space-x-4">
          <a href="astor/absensi/absensi.php" class="rounded-md hover:bg-[#f68b1f] px-3 py-2 text-sm text-[#f68b1f] font-medium hover:text-white">presensi LEG</a>
          <a href="login.php" class="rounded-md px-3 py-2 text-sm font-medium text-[#f68b1f] hover:bg-[#f68b1f] hover:text-white">Home</a>
          <a href="#" class="rounded-md px-2 py-2 text-sm font-medium text-[#f68b1f] hover:bg-[#f68b1f] hover:text-white">Biodata</a>
          <a href="#" class="rounded-md px-2 py-2 text-sm font-medium text-[#f68b1f] hover:bg-[#f68b1f] hover:text-white">Daftar KTB</a>
          <a href="#" class="rounded-md px-2 py-2 text-sm font-medium text-[#f68b1f] hover:bg-[#f68b1f] hover:text-white">Kegiatan</a>
          <a href="#" class="rounded-md px-2 py-2 text-sm font-medium text-[#f68b1f] hover:bg-[#f68b1f] hover:text-white">Pendaftaran</a>
          <a href="#" class="rounded-md px-2 py-2 text-sm font-medium text-[#f68b1f] hover:bg-[#f68b1f] hover:text-white">F.A.Q</a>
          <a href="#" class="rounded-md px-2 py-2 text-sm font-medium bg-[#f68b1f] text-white hover:scale-115 transition-transform duration-300">Login</a>
        </div>
      </div>

      <!-- Mobile Menu Button (HARUS di dalam .relative.flex) -->
      <div class="flex lg:hidden ml-auto">
        <button type="button" id="mobile-menu-button" class="relative inline-flex items-center justify-center rounded-md p-2 hover:bg-gray-700 hover:text-white focus:ring-2 focus:ring-white focus:outline-none focus:ring-inset">
          <span class="sr-only">Open main menu</span>
          <!-- Hamburger icon -->
          <svg id="hamburger-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="w-6 h-6">
            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
          <!-- Close icon -->
          <svg id="close-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="w-6 h-6 hidden">
            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </button>
      </div>

    </div>
  </div>
</nav>

    

    <!-- Mobile Menu Modal -->
    <div id="mobile-modal" class="fixed inset-0 z-50 hidden">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50" id="modal-backdrop"></div>
        
        <!-- Modal Content -->
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="relative bg-white rounded-lg shadow-xl max-w-sm w-full mx-auto transform transition-all">
                <!-- Modal Header -->
                <div class="flex items-center justify-between p-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Menu</h3>
                    <button id="close-modal" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div class="p-4">
                    <div class="space-y-2">
                        <a href="#" class="block w-full text-left px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-md transition-colors">Dashboard</a>
                        <a href="#" class="block w-full text-left px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-md transition-colors">Team</a>
                        <a href="#" class="block w-full text-left px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-md transition-colors">Projects</a>
                        <a href="#" class="block w-full text-left px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-100 rounded-md transition-colors">Calendar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileModal = document.getElementById('mobile-modal');
        const closeModal = document.getElementById('close-modal');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');

        function toggleMobileMenu() {
            const isHidden = mobileModal.classList.contains('hidden');
            
            if (isHidden) {
                mobileModal.classList.remove('hidden');
                hamburgerIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Prevent scrolling
            } else {
                mobileModal.classList.add('hidden');
                hamburgerIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
                document.body.style.overflow = 'auto'; // Restore scrolling
            }
        }

        mobileMenuButton.addEventListener('click', toggleMobileMenu);
        closeModal.addEventListener('click', toggleMobileMenu);

        // Close modal when clicking backdrop
        mobileModal.addEventListener('click', function(e) {
            if (e.target === mobileModal || e.target.classList.contains('bg-black')) {
                toggleMobileMenu();
            }
        });

        // Profile dropdown toggle for mobile
        const profileButton = document.getElementById('profile-button');
        const profileMenu = document.getElementById('profile-menu');

        profileButton.addEventListener('click', function() {
            profileMenu.classList.toggle('hidden');
        });

        // Profile dropdown toggle for desktop
        const profileButtonDesktop = document.getElementById('profile-button-desktop');
        const profileMenuDesktop = document.getElementById('profile-menu-desktop');

        profileButtonDesktop.addEventListener('click', function() {
            profileMenuDesktop.classList.toggle('hidden');
        });

        // Close profile dropdown when clicking outside
        document.addEventListener('click', function(e) {
            // Mobile profile dropdown
            if (!profileButton.contains(e.target) && !profileMenu.contains(e.target)) {
                profileMenu.classList.add('hidden');
            }
            // Desktop profile dropdown
            if (!profileButtonDesktop.contains(e.target) && !profileMenuDesktop.contains(e.target)) {
                profileMenuDesktop.classList.add('hidden');
            }
        });

        // Close mobile modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !mobileModal.classList.contains('hidden')) {
                toggleMobileMenu();
            }
        });
    </script>
    