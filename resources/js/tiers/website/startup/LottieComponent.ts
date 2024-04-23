/**
 * LottieComponent.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, April 19, 2024 at 09:19 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/LottieComponent.vue"
import bootstrap from "../bootstrap/LottieComponent"

const app = createApp("lottiecomponent", AppComponent)
bootstrap(app)
app.mount()
