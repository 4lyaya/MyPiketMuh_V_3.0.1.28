<!-- Alerts -->
@if (session('success'))
    <div id="alert-success"
        class="flex items-center gap-3 p-4 mb-6 text-green-800 rounded-xl bg-green-50 border border-green-200 dark:bg-green-900/30 dark:border-green-700">
        <i class="fas fa-check-circle text-green-600"></i>
        <span class="text-sm font-medium">{{ session('success') }}</span>
        <button data-dismiss-target="#alert-success" aria-label="Close"
            class="ml-auto -mx-1.5 -my-1.5 bg-green-50 text-green-500 rounded-lg p-1.5 hover:bg-green-200 dark:hover:bg-green-800">
            <i class="fas fa-times w-4 h-4"></i>
        </button>
    </div>
@endif

@if (session('error'))
    <div id="alert-error"
        class="flex items-center gap-3 p-4 mb-6 text-red-800 rounded-xl bg-red-50 border border-red-200 dark:bg-red-900/30 dark:border-red-700">
        <i class="fas fa-exclamation-circle text-red-600"></i>
        <span class="text-sm font-medium">{{ session('error') }}</span>
        <button data-dismiss-target="#alert-error" aria-label="Close"
            class="ml-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg p-1.5 hover:bg-red-200 dark:hover:bg-red-800">
            <i class="fas fa-times w-4 h-4"></i>
        </button>
    </div>
@endif

@if (session('warning'))
    <div id="alert-warning"
        class="flex items-center gap-3 p-4 mb-6 text-yellow-800 rounded-xl bg-yellow-50 border border-yellow-200 dark:bg-yellow-900/30 dark:border-yellow-700">
        <i class="fas fa-exclamation-triangle text-yellow-600"></i>
        <span class="text-sm font-medium">{{ session('warning') }}</span>
        <button data-dismiss-target="#alert-warning" aria-label="Close"
            class="ml-auto -mx-1.5 -my-1.5 bg-yellow-50 text-yellow-500 rounded-lg p-1.5 hover:bg-yellow-200 dark:hover:bg-yellow-800">
            <i class="fas fa-times w-4 h-4"></i>
        </button>
    </div>
@endif

@if (session('info'))
    <div id="alert-info"
        class="flex items-center gap-3 p-4 mb-6 text-blue-800 rounded-xl bg-blue-50 border border-blue-200 dark:bg-blue-900/30 dark:border-blue-700">
        <i class="fas fa-info-circle text-blue-600"></i>
        <span class="text-sm font-medium">{{ session('info') }}</span>
        <button data-dismiss-target="#alert-info" aria-label="Close"
            class="ml-auto -mx-1.5 -my-1.5 bg-blue-50 text-blue-500 rounded-lg p-1.5 hover:bg-blue-200 dark:hover:bg-blue-800">
            <i class="fas fa-times w-4 h-4"></i>
        </button>
    </div>
@endif

@if ($errors->any())
    <div id="alert-validation"
        class="flex items-start gap-3 p-4 mb-6 text-red-800 rounded-xl bg-red-50 border border-red-200 dark:bg-red-900/30 dark:border-red-700">
        <i class="fas fa-exclamation-circle text-red-600 mt-0.5"></i>
        <div class="flex-1">
            <p class="text-sm font-medium mb-2">Terjadi kesalahan:</p>
            <ul class="text-sm list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button data-dismiss-target="#alert-validation" aria-label="Close"
            class="ml-auto -mx-1.5 -my-1.5 bg-red-50 text-red-500 rounded-lg p-1.5 hover:bg-red-200 dark:hover:bg-red-800">
            <i class="fas fa-times w-4 h-4"></i>
        </button>
    </div>
@endif
