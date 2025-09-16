<style>html,body { padding: 0; margin:0; }</style>
<div style="font-family:Arial,Helvetica,sans-serif; line-height: 1.5; font-weight: normal; font-size: 15px; color: #2F3044; min-height: 100%; margin:0; padding:0; width:100%; background-color:#edf2f7">
	<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;margin:0 auto; padding:0; max-width:600px">
		<tbody>
			<tr>
				<td align="left" valign="center">
					<div style="text-align:left; margin: 0 20px; padding: 40px; background-color:#ffffff; border-radius: 6px">
						<!--begin:Email content-->
						<div style="padding-bottom: 30px; font-size: 17px;">
							<strong>Hello {{ $user->fname.' '.$user->lname }},</strong>
						</div>
						<div style="padding-bottom: 30px">Welcome to {{ config('app.name') }}!</div>
						<div style="padding-bottom: 30px">You have been invited to be part of {{ config('app.name') }}. Please login using these credentials: </div>
                        <div style="padding-bottom: 30px">
                            Email Address: {{ $user->email }}<br>
                            Password: {{ $password }}
                        </div>
						<div style="padding-bottom: 10px">Kind regards,
						<br>{{ config('app.name') }}
						<tr>
							<td align="center" valign="center" style="font-size: 13px; text-align:center;padding: 20px; color: #6d6e7c;">
								<p>Copyright &copy; {{ config('app.name') }}.</p>
							</td>
						</tr></br></div>
					</div>
				</td>
			</tr>
		</tbody>
	</table>
</div>