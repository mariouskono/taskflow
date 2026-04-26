<div class="flex flex-col gap-8 w-full max-w-2xl mx-auto">
    <!-- Header Section -->
    <div class="text-center space-y-2">
        <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl text-gray-900 dark:text-white">Manajemen Tugas</h2>
        <p class="text-gray-500 dark:text-gray-400">Atur hari Anda agar lebih produktif dan terorganisir.</p>
    </div>

    <!-- Alert Success -->
    <?php if(isset($_SESSION['success'])): ?>
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg dark:bg-green-900/30 dark:border-green-400 shadow-sm flex items-center gap-3 animate-fade-in-down" id="success-alert">
            <i data-lucide="check-circle-2" class="text-green-500 dark:text-green-400"></i>
            <p class="text-green-700 dark:text-green-300 font-medium"><?= htmlspecialchars($_SESSION['success']) ?></p>
            <button onclick="document.getElementById('success-alert').remove()" class="ml-auto text-green-500 hover:text-green-700 dark:hover:text-green-300">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- Alert Error -->
    <?php if(isset($_SESSION['error'])): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg dark:bg-red-900/30 dark:border-red-400 shadow-sm flex items-center gap-3 animate-fade-in-down" id="error-alert">
            <i data-lucide="alert-circle" class="text-red-500 dark:text-red-400"></i>
            <p class="text-red-700 dark:text-red-300 font-medium"><?= htmlspecialchars($_SESSION['error']) ?></p>
            <button onclick="document.getElementById('error-alert').remove()" class="ml-auto text-red-500 hover:text-red-700 dark:hover:text-red-300">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- Form Section -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300">
        <form action="/store" method="POST" class="flex flex-col gap-4">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Judul Tugas</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="pen-line" class="text-gray-400 w-5 h-5"></i>
                    </div>
                    <input type="text" name="title" id="title" required
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl leading-5 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors duration-300"
                        placeholder="Misal: Belajar PHP Dasar">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Detail/Deskripsi (Opsional)</label>
                <textarea name="description" id="description" rows="2"
                    class="block w-full p-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors duration-300"
                    placeholder="Catatan tambahan..."></textarea>
            </div>

            <div class="flex justify-end mt-2">
                <button type="submit" class="inline-flex justify-center items-center py-2.5 px-6 border border-transparent shadow-sm text-sm font-medium rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800 transition-colors duration-200">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                    Tambah Tugas
                </button>
            </div>
        </form>
    </div>

    <!-- Task List Section -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50/50 dark:bg-gray-800/50">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 flex items-center gap-2">
                <i data-lucide="list-todo" class="w-5 h-5 text-indigo-500"></i>
                Daftar Tugas
            </h3>
            <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-indigo-900/50 dark:text-indigo-300">
                <?= $tasksCount ?> total
            </span>
        </div>
        
        <?php if($tasksCount > 0): ?>
            <ul class="divide-y divide-gray-100 dark:divide-gray-700">
                <?php foreach($tasksObj as $task): ?>
                    <li class="group px-6 py-5 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors duration-200">
                        
                        <!-- Task Display View -->
                        <div id="view-task-<?= $task->id ?>" class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-4 flex-grow">
                                <!-- Toggle Button -->
                                <form action="/update?id=<?= $task->id ?>" method="POST" class="flex-shrink-0 mt-0.5">
                                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                    <input type="hidden" name="toggle_completion" value="1">
                                    <button type="submit" class="rounded-full p-1 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors <?= $task->is_completed ? 'text-green-500 hover:text-green-600' : 'text-gray-300 hover:text-indigo-500 dark:text-gray-600 dark:hover:text-indigo-400' ?>">
                                        <?php if($task->is_completed): ?>
                                            <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                                        <?php else: ?>
                                            <i data-lucide="circle" class="w-6 h-6"></i>
                                        <?php endif; ?>
                                    </button>
                                </form>
                                
                                <!-- Task Content -->
                                <div class="flex flex-col">
                                    <span class="text-base <?= $task->is_completed ? 'line-through text-gray-400 dark:text-gray-500' : 'text-gray-800 dark:text-gray-200 font-semibold' ?> transition-all duration-300">
                                        <?= htmlspecialchars($task->title) ?>
                                    </span>
                                    
                                    <?php if($task->description): ?>
                                    <p class="mt-1 text-sm <?= $task->is_completed ? 'text-gray-400 dark:text-gray-600' : 'text-gray-600 dark:text-gray-400' ?>">
                                        <?= htmlspecialchars($task->description) ?>
                                    </p>
                                    <?php endif; ?>

                                    <span class="text-xs text-gray-400 dark:text-gray-500 flex items-center gap-1 mt-2">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                        <?= time_elapsed_string($task->created_at) ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-1 flex-shrink-0 transition-opacity duration-200">
                                <button type="button" onclick="toggleEdit('<?= $task->id ?>')" class="p-2 text-gray-400 hover:text-blue-500 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>
                                <form action="/destroy?id=<?= $task->id ?>" method="POST">
                                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-red-500">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Task Edit View (Hidden by default) -->
                        <div id="edit-task-<?= $task->id ?>" class="hidden">
                            <form action="/update?id=<?= $task->id ?>" method="POST" class="flex flex-col gap-3">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                
                                <input type="text" name="title" value="<?= htmlspecialchars($task->title) ?>" required
                                    class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm">
                                
                                <textarea name="description" rows="2"
                                    class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm"><?= htmlspecialchars($task->description) ?></textarea>

                                <div class="flex justify-end gap-2 mt-2">
                                    <button type="button" onclick="toggleEdit('<?= $task->id ?>')" class="py-1.5 px-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none">
                                        Batal
                                    </button>
                                    <button type="submit" class="py-1.5 px-3 border border-transparent rounded-lg text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none">
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="p-12 flex flex-col items-center justify-center text-center">
                <div class="w-20 h-20 bg-gray-50 dark:bg-gray-700/50 rounded-full flex items-center justify-center mb-4">
                    <i data-lucide="inbox" class="w-8 h-8 text-gray-400 dark:text-gray-500"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-1">Belum ada tugas</h4>
                <p class="text-sm text-gray-500 dark:text-gray-400">Mulailah dengan menambahkan tugas pertama Anda di atas.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    function toggleEdit(id) {
        const viewDiv = document.getElementById('view-task-' + id);
        const editDiv = document.getElementById('edit-task-' + id);
        
        if (viewDiv.classList.contains('hidden')) {
            viewDiv.classList.remove('hidden');
            editDiv.classList.add('hidden');
        } else {
            viewDiv.classList.add('hidden');
            editDiv.classList.remove('hidden');
        }
        
        // Re-render icons since they might have been hidden initially
        setTimeout(() => {
            if(window.lucide) {
                window.lucide.createIcons();
            }
        }, 10);
    }
</script>

<style>
    @keyframes fadeInDown {
        0% { opacity: 0; transform: translateY(-10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down {
        animation: fadeInDown 0.4s ease-out forwards;
    }
</style>
