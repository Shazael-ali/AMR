/**
 * Listings.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, July 8, 2024 at 11:01 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Listings.vue"
import bootstrap from "../bootstrap/Listings"

const app = createApp("listings", AppComponent)
bootstrap(app)
app.mount()
