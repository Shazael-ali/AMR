/**
 * Partners.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, April 19, 2024 at 09:19 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Partners.vue"
import bootstrap from "../bootstrap/Partners"

const app = createApp("partners", AppComponent)
bootstrap(app)
app.mount()
