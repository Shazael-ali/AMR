/**
 * LottieComponent.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, June 24, 2025 at 12:44 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/LottieComponent.vue"
import bootstrap from "../bootstrap/LottieComponent"

const app = createApp("lottiecomponent", AppComponent)
bootstrap(app)
app.mount()
