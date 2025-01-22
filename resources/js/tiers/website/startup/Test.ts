/**
 * Test.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, January 20, 2025 at 09:57 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Test.vue"
import bootstrap from "../bootstrap/Test"

const app = createApp("test", AppComponent)
bootstrap(app)
app.mount()
