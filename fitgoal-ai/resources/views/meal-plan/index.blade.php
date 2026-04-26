<x-app-layout>
    <div class="flex-grow pt-8 pb-24 md:pb-12 px-4 md:px-container-padding">
        <div class="container mx-auto max-w-5xl">
            @include('profile.partials.meal-plan', ['mealPlan' => $mealPlan])
        </div>
    </div>
</x-app-layout>
