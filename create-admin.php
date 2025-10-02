<!-- create-admin.php -->
<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow-md">
  <h2 class="text-2xl font-bold mb-4 text-gray-800">Create New Admin</h2>

  <div id="adminMessage" class="mb-4"></div>

  <form id="createAdminForm" class="space-y-4">
    <div>
      <label class="block text-gray-700 font-semibold mb-1">Name</label>
      <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded">
    </div>

    <div>
      <label class="block text-gray-700 font-semibold mb-1">Email</label>
      <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded">
    </div>

    <div>
      <label class="block text-gray-700 font-semibold mb-1">Password</label>
      <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded">
    </div>

    <button type="submit" class="bg-amber-700 hover:bg-amber-800 text-white font-semibold px-6 py-2 rounded">
      Create Admin
    </button>
  </form>
</div>
