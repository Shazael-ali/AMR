/**
 * InnerActions.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, May 27, 2024 at 08:35 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/InnerActions.vue"
import bootstrap from "../bootstrap/InnerActions"

const app = createApp("inneractions", AppComponent)
bootstrap(app)
app.mount()
