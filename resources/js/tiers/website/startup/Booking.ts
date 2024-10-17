/**
 * Booking.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, July 18, 2024 at 02:37 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Booking.vue"
import bootstrap from "../bootstrap/Booking"

const app = createApp("booking", AppComponent)
bootstrap(app)
app.mount()
