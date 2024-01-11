/**
 * signup.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, September 18, 2023 at 09:45 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/signup.vue"
import bootstrap from "../bootstrap/signup"

const app = createApp("signup", AppComponent)
bootstrap(app)
app.mount()
