import './bootstrap';

document.querySelectorAll('.dc-menu-toggle').forEach((button) => {
    const navigation = document.getElementById(button.getAttribute('aria-controls'));

    if (!navigation) {
        return;
    }

    button.addEventListener('click', () => {
        const isExpanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!isExpanded));
        navigation.classList.toggle('is-open', !isExpanded);
    });

    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            button.setAttribute('aria-expanded', 'false');
            navigation.classList.remove('is-open');
        });
    });
});
