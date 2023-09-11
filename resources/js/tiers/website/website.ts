/**
 * website.ts Common Script File
 *
 * @project yii2
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, July 10, 2023 at 11:49 AM GMT+3
 *
 */
import AOS from 'aos';
import 'aos/dist/aos.css';
import "@scss/tiers/website/website.scss";
import "@/native";

(() => {

    function main() {
        AOS.init({
            once: true,
            duration: 650, // values from 0 to 3000, with step 50ms
        });

        // Get the body element
        const body = document.querySelector('body');
        const loader = document.querySelector('#loader-wrapper') as HTMLElement;

        // Remove the "loader-init" class and add the "loaded" class to the body element
        body?.classList.remove('loader-init');
        body?.classList.add('loaded');
        setTimeout(() => {
            loader.style.display = 'none';
        }, 400);
        // Bind a "beforeunload" event to the window object
        window.addEventListener('beforeunload', function () {
            // Remove the "loaded" class and add the "reload" class to the body element
            body?.classList.remove('loaded');
            body?.classList.add('reload');
        });

        // Wait for the DOM to be fully loaded
        // Get a reference to the 'apply-button' and 'career-form-section'
        const applyButton = document.querySelector(".apply-button") as HTMLElement;
        const careerFormSection = document.querySelector(".career-form-section") as HTMLElement;
        if (applyButton && careerFormSection) {
            applyButton.addEventListener("click", () => {
                // Scroll to the 'career-form-section'
                careerFormSection.scrollIntoView({ behavior: "smooth" });
            });
        }


    }

    document.addEventListener("readystatechange", async (event: any) => {
        if (event.target.readyState === 'complete') {
            // (await import("@/modules/theme"))?.initTheme?.()
            main()
        }
    })

})()
