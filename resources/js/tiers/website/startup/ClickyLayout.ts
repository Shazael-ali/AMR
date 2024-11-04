/**
 * ClickyLayout.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, November 1, 2024 at 11:24 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ClickyLayout.vue"
import bootstrap from "../bootstrap/ClickyLayout"

const app = createApp("clickylayout", AppComponent)
bootstrap(app)
app.mount()
