import './bootstrap';

const menuButton = document.querySelector('[data-menu-button]');
const mobileMenu = document.querySelector('[data-mobile-menu]');

menuButton?.addEventListener('click', () => {
    mobileMenu?.classList.toggle('hidden');
});

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('[data-reveal]').forEach((element) => observer.observe(element));

const map = document.querySelector('#delivery-map');

if (map?.dataset.key && map.dataset.lat && map.dataset.lng) {
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=${map.dataset.key}&callback=initDeliveryMap`;
    script.async = true;
    window.initDeliveryMap = () => {
        const center = {
            lat: Number(map.dataset.lat),
            lng: Number(map.dataset.lng),
        };
        const googleMap = new window.google.maps.Map(map, { center, zoom: 14 });
        new window.google.maps.Marker({ position: center, map: googleMap });
    };
    document.head.appendChild(script);
} else if (map) {
    map.innerHTML = '<div class="grid h-full place-items-center p-6 text-center text-sm text-zinc-300">Google Maps API prête: ajoutez GOOGLE_MAPS_API_KEY dans .env</div>';
}

if ('geolocation' in navigator) {
    document.querySelectorAll('[data-geolocate]').forEach((button) => {
        button.addEventListener('click', () => {
            navigator.geolocation.getCurrentPosition((position) => {
                document.querySelector(button.dataset.latTarget).value = position.coords.latitude;
                document.querySelector(button.dataset.lngTarget).value = position.coords.longitude;
            });
        });
    });
}
