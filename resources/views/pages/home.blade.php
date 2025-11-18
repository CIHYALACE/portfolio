<x-layout>
    <div class="flex h-screen">
        <div class="p-20 w-1/2 flex flex-col justify-center font-momo align-middle bg-amber-40">
            <h2 class="text-5xl font-extrabold my-3" data-aos="slide-right" data-aos-delay="800">Hi There!</h2>
            <h1 class="text-5xl font-extrabold my-3" data-aos="slide-right" data-aos-delay="1000">I'M <span class="font-train-one text-yellow-400">AbdelRahman</span></h1>
            <h3 class="text-base font-bold bg-yellow-400 px-2 inline-block w-fit my-3" data-aos="fade-right" data-aos-delay="1200">Full-Stack Web Developer</h3>
            <p class="text-base font-thin text-gray-800 my-3" data-aos="fade-up" data-aos-delay="1400">
                Lorem ipsum dolor sit amet consectetur adipisicing elit.
                Praesentium obcaecati delectus officia voluptas, cum cupiditate ut, iusto numquam, provident perferendis culpa quasi.
                Odio modi, numquam quam cupiditate et iure hic.
            </p>
            <a href="{{ route('aboutme') }}" class="button rounded-full p-3 w-1/3 bg-yellow-400 text-gray-900 my-3 inline-block text-center" data-aos="fade-up" data-aos-delay="1600">
                MORE ABOUT ME
            </a>
        </div>
        <div class="w-1/2 overflow-hidden">
            <img src="/images/profile.png" alt="hero image" class="w-full h-full object-cover object-[25%_35%] grayscale" data-aos="slide-left" data-aos-duration="1000">
        </div>
    </div>
</x-layout>