/**
 * ChangePassword.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, July 2, 2024 at 04:22 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ChangePassword.vue"
import bootstrap from "../bootstrap/ChangePassword"

const app = createApp("changepassword", AppComponent)
bootstrap(app)
app.mount()
