<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Choose Your Payment Plan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold mb-4">Welcome {{ Auth::user()->name }}!</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            To access the booking calendar, please choose your payment plan:
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        <!-- One-Time Payment -->
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6 text-center hover:shadow-lg transition-shadow">
                            <div class="mb-4">
                                <h4 class="text-xl font-semibold mb-2">One-Time Payment</h4>
                                <div class="text-3xl font-bold text-blue-600 dark:text-blue-400 mb-2">$50</div>
                                <p class="text-gray-600 dark:text-gray-400">Lifetime access</p>
                            </div>
                            
                            <ul class="text-left mb-6 space-y-2">
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Full access to booking calendar
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    No recurring charges
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Lifetime updates
                                </li>
                            </ul>
                            
                            <form action="{{ route('payment.process-one-time') }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit"
                                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition-colors">
                                    Choose One-Time Payment
                                </button>
                            </form>
                        </div>

                        <!-- Monthly Subscription -->
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6 text-center hover:shadow-lg transition-shadow">
                            <div class="mb-4">
                                <h4 class="text-xl font-semibold mb-2">Monthly Subscription</h4>
                                <div class="text-3xl font-bold text-green-600 dark:text-green-400 mb-2">$10<span class="text-sm font-normal">/month</span></div>
                                <p class="text-gray-600 dark:text-gray-400">Cancel anytime</p>
                            </div>
                            
                            <ul class="text-left mb-6 space-y-2">
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Full access to booking calendar
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Lower upfront cost
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Cancel anytime
                                </li>
                            </ul>
                            
                            <form action="{{ route('payment.process-monthly') }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit"
                                        class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition-colors">
                                    Choose Monthly Plan
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="text-center mt-8">
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            Secure payment processing. Your data is protected.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
