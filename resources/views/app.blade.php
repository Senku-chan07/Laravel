<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title inertia>HardwareHub</title>
        <script>
            // Quick runtime check: if you don't see this in the browser console,
            // the client JS is not running or the console is filtered/blocked.
            console.log('HardwareHub inline script executed');
            window.__HARDWAREHUB_TEST = true;
        </script>
        @vite('resources/js/app.js')
        <script>
            // Post-load diagnostic: check for Vue app mounting after bundles run
            (function pollVue() {
                function report(prefix) {
                    try {
                        const el = document.getElementById('app');
                        console.log(prefix + ' - __vue_app__:', !!(el && el.__vue_app__));
                        console.log(prefix + ' - innerHTML length:', el ? el.innerHTML.length : 'no-el');
                        console.log(prefix + ' - data-page component:', el && el.dataset && el.dataset.page ? JSON.parse(el.dataset.page).component : 'no-data');
                    } catch (e) {
                        console.log('pollVue error', e);
                    }
                }

                // check a few times after load
                setTimeout(() => report('after 500ms'), 500);
                setTimeout(() => report('after 1500ms'), 1500);
                setTimeout(() => report('after 3000ms'), 3000);
            })();
        </script>
        @inertiaHead
    </head>
    <body>
        @inertia
    </body>
</html>
