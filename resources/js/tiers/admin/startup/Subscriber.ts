/**
 * Subscriber.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, July 10, 2024 at 09:35 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Subscriber.vue"
import bootstrap from "../bootstrap/Subscriber"

const app = createApp("subscriber", AppComponent)
bootstrap(app)
app.mount()
