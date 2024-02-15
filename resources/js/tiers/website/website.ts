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
import { successToast } from '@/modules/bootstrap/lib/toast';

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
        const header = document.querySelector('.header-wrapper') as HTMLElement;

        window.addEventListener('scroll', scrollToTop);


        const scrollerButton = document.querySelector('.scroll-to-top') as HTMLElement;
        scrollerButton.addEventListener('click', () => {
            // Scroll to the top of the page smoothly
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        if (body?.classList.contains('route-default-index')) {
            window.addEventListener('scroll', handleScroll);

        }

        if (body?.classList.contains('single-offplan')) {
            const galleryBtn = document.getElementById('offplan-modal-button') as HTMLElement
            const ClickyModal = document.querySelector('.fit-row') as HTMLElement

            galleryBtn.addEventListener('click', () => {
                ClickyModal.click()
            });
        }

        function handleScroll() {
            const banner = document.querySelector('.home-banner') as HTMLElement;

            const headerHeight = header.offsetHeight;
            const bannerHeight = banner.offsetHeight;
            const headerOffsetTop = header.offsetTop;

            if (headerOffsetTop >= headerHeight && headerOffsetTop < headerHeight + bannerHeight) {
                header.classList.add('transparent');
                header.classList.remove('white');
            } else {
                header.classList.remove('transparent');
                header.classList.remove('white');
            }
            if (headerOffsetTop > headerHeight + bannerHeight) {
                header.classList.add('white');
            }
        }
        function scrollToTop() {
            const body = document.querySelector('.main-layout') as HTMLElement;

            const headerOffsetTop = header.offsetTop;
            const bodyHeight = body.offsetHeight;

            if (headerOffsetTop >= bodyHeight / 2) {
                scrollerButton.classList.add('active');
            } else {
                scrollerButton.classList.remove('active');
            }

        }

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

        const copyButton = document.getElementById("copyLink")

        if (copyButton) {
            copyButton.addEventListener("click", () => {
                const currentURL = window.location.href

                // Use the Clipboard API to copy the URL to the clipboard
                navigator.clipboard
                    .writeText(currentURL)
                    .then(() => {
                        successToast("Success", "Link Copied!")
                    })
                    .catch((err) => {
                        console.error("Failed to copy URL: ", err)
                        // Handle any errors that occurred during copying
                    })
            })
        }


    }

    document.addEventListener("readystatechange", async (event: any) => {
        if (event.target.readyState === 'complete') {
            // (await import("@/modules/theme"))?.initTheme?.()
            main()
        }
    })

})()
