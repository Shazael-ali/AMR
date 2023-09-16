/**
 * Subscribe.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, August 23, 2023 at 04:05 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Subscribe.vue"
import bootstrap from "../bootstrap/Subscribe"

const app = createApp("subscribe", AppComponent)
bootstrap(app)
app.mount()
