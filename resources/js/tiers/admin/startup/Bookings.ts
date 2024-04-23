/**
 * Bookings.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, April 19, 2024 at 09:19 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Bookings.vue"
import bootstrap from "../bootstrap/Bookings"

const app = createApp("bookings", AppComponent)
bootstrap(app)
app.mount()
