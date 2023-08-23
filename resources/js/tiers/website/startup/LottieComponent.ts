/**
 * LottieComponent.vue Startup File
 *
 * @project amr
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, August 22, 2023 at 12:00 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/LottieComponent.vue"
import bootstrap from "../bootstrap/LottieComponent"

const app = createApp("lottiecomponent", AppComponent)
bootstrap(app)
app.mount()
