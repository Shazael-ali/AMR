/**
 * LottieComponent.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, May 27, 2024 at 08:35 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/LottieComponent.vue"
import bootstrap from "../bootstrap/LottieComponent"

const app = createApp("lottiecomponent", AppComponent)
bootstrap(app)
app.mount()
