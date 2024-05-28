/**
 * Profile.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, May 27, 2024 at 08:35 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Profile.vue"
import bootstrap from "../bootstrap/Profile"

const app = createApp("profile", AppComponent)
bootstrap(app)
app.mount()
