/**
 * Swiper.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, June 27, 2024 at 09:58 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Swiper.vue"
import bootstrap from "../bootstrap/Swiper"

const app = createApp("swiper", AppComponent)
bootstrap(app)
app.mount()
