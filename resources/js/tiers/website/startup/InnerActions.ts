/**
 * InnerActions.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, January 3, 2024 at 11:16 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/InnerActions.vue"
import bootstrap from "../bootstrap/InnerActions"

const app = createApp("inneractions", AppComponent)
bootstrap(app)
app.mount()
