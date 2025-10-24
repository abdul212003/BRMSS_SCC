<!-- resources/views/livewire/registration-status.blade.php -->

<div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md mb-5">
        <div class="flex justify-center">
            <!-- Application Logo or Icon -->
            <div class="d-flex justify-content-center align-items-center rounded-circle"
                style="width: 20rem; height: 20rem;">
                <img src="{{ asset('img/SCC-LOGO.png') }}" alt="SCC LOGO" class="img-fluid"
                    style="width: 100%; height: 100%; object-fit: contain;">
            </div>
        </div>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
            <!-- Success Message -->
            <div class="rounded-md bg-green-50 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-green-800">
                            Registration Submitted
                        </h3>
                        <div class="mt-2 text-sm text-green-700">
                            <p>Your registration request has been submitted. Please wait for the admin to approve your
                                request.</p>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Back Button -->
            <div class="mt-6">
                <a href="{{ route('logout') }}"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Back</a>
            </div>
        </div>
    </div>
</div>
