/**
 * Booking.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, November 2, 2023 at 12:15 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Booking.vue"
import bootstrap from "../bootstrap/Booking"

const app = createApp("booking", AppComponent)
bootstrap(app)
app.mount()
