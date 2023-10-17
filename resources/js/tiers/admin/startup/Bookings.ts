/**
 * Bookings.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, October 11, 2023 at 12:24 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Bookings.vue"
import bootstrap from "../bootstrap/Bookings"

const app = createApp("bookings", AppComponent)
bootstrap(app)
app.mount()
