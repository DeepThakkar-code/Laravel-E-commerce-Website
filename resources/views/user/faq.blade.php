<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - E-Commerce Store</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-gray-100 font-sans">

<!-- HEADER -->
@include('user.header')

<!-- FAQ SECTION -->
<section class="max-w-4xl mx-auto mt-10 px-4">
    <h2 class="text-3xl font-bold text-center mb-8">
        Frequently Asked Questions
    </h2>

    <div class="space-y-4">

        @foreach($faqs as $faq)

            {{-- Only ACTIVE FAQs --}}
            @if($faq->faq_status == 1)

            <div class="bg-white rounded-lg shadow-md">

                <!-- Question -->
                <button class="w-full text-left px-6 py-4 flex justify-between items-center faq-toggle">
                    <span class="font-medium">
                        {{ $faq->faq_question }}
                    </span>
                    <i class="fas fa-chevron-down"></i>
                </button>

                <!-- Answer -->
                <div class="px-6 pb-4 text-gray-600 hidden faq-content">
                    {{ $faq->faq_answer }}
                </div>

            </div>

            @endif

        @endforeach

    </div>
</section>

<!-- FOOTER -->
@include('user.footer')

<!-- SCRIPT (Accordion Toggle) -->
<script>
    document.querySelectorAll('.faq-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const content = btn.nextElementSibling;
            content.classList.toggle('hidden');
        });
    });
</script>

</body>
</html>