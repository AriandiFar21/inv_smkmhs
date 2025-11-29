<div class="flex justify-between">
  <div>
    <h1 class="text-2xl font-semibold text-gray-800">Dashboard Admin</h1>
  </div>
  <div class="flex items-center me-[20px] mt-[10px]">
    <div class="relative inline-block text-left">
      <span class="rounded-md shadow-sm">
        <button
          id="dropdownButton"
          class="inline-flex justify-center w-full px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition duration-150 ease-in-out bg-white border border-gray-300 rounded-md hover:text-gray-500 focus:outline-none focus:border-blue-300 focus:shadow-outline-blue active:bg-gray-50 active:text-gray-800"
          type="button"
        >
          <div class="flex items-center">
            <span class="relative inline-block">
              <img
                src="https://static.vecteezy.com/system/resources/thumbnails/002/387/693/small_2x/user-profile-icon-free-vector.jpg"
                class="object-cover w-10 h-10 rounded-full"
              />
              <span
                class="absolute animate-pulse top-0 right-0 w-4 h-4 bg-green-500 border-2 border-white rounded-full"
              ></span>
            </span>
            <span class="ml-3"><?=$_SESSION['nama_petugas'] ?> | Operator</span>
          </div>

          <svg
            class="w-5 h-5 ml-2 -mr-1"
            viewBox="0 0 20 20"
            fill="currentColor"
          >
            <path
              fill-rule="evenodd"
              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
              clip-rule="evenodd"
            ></path>
          </svg>
        </button>
      </span>
      <div
        id="dropdownMenu"
        class="hidden absolute right-0 w-56 mt-2 origin-top-right bg-white border border-gray-200 divide-y divide-gray-100 rounded-md shadow-lg outline-none"
      >
        <div class="px-4 py-3">
          <p class="text-sm leading-5">Signed in as</p>
          <p class="text-sm font-medium leading-5 text-gray-900 truncate">
            Nama : <?=$_SESSION['nama_petugas'] ?>
          </p>
        </div>
        <div class="py-1">
          <a
            href="javascript:void(0)"
            class="text-gray-700 flex justify-between w-full px-4 py-2 text-sm leading-5 text-left"
            >Account settings</a
          >
          <span
            class="flex justify-between w-full px-4 py-2 text-sm leading-5 text-left text-gray-700 cursor-not-allowed opacity-50"
            aria-disabled="true"
            >Fitur Tambahan (Nanti)</span
          >
          <div class="py-1">
            <a
              href="../logout.php"
              class="text-gray-700 flex justify-between w-full px-4 py-2 text-sm leading-5 text-left"
              >Sign out</a
            >
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const dropdownButton = document.getElementById('dropdownButton');
  const dropdownMenu = document.getElementById('dropdownMenu');

  // Toggle dropdown menu
  dropdownButton.addEventListener('click', () => {
    dropdownMenu.classList.toggle('hidden');
  });

  // Close dropdown if clicked outside
  window.addEventListener('click', (e) => {
    if (!dropdownButton.contains(e.target)) {
      dropdownMenu.classList.add('hidden');
    }
  });
</script>
