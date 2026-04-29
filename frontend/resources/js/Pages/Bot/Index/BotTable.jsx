export function BotTable({bots, deleteBot, copyBot, archiveBot}) {

    return <table className="table">
        <thead>
        <tr>
            <th scope="col">№</th>
            <th scope="col">Название</th>
            <th scope="col">Включен</th>
            <th scope="col">Действия</th>
        </tr>
        </thead>
        <tbody>
        {
            bots.map((bot, index) => {
                return <tr key={index}>
                    <th scope="row">{index}</th>
                    <td><a href={`/bot/${bot.id}/funnel`} target={'_blank'}>{bot.name}</a></td>
                    <td>{bot.enable ? 'Да' : 'Нет' }</td>
                    <td>
                        <button type="button"
                                className="btn btn-danger btn-sm"
                                onClick={() => deleteBot(parseInt(bot.id, 10))}>Удалить
                        </button>
                        <a href={`/bot/${bot.id}`} className="btn btn-info btn-sm" target="_blank">Редактировать</a>
                        <a href={`/bot/${bot.id}/funnel/${bot.funnelId}/rule/${bot.ruleId}/step`}
                           className="btn btn-info btn-sm" target="_blank">Контент</a>
                        {/*<a href={`/bot/${bot.id}/variable`} className="btn btn-info btn-sm">Переменные</a>*/}
                        {/*<a href={`/bot/${bot.id}/step-tag`} className="btn btn-info btn-sm">Теги</a>*/}
                        <button className="btn btn-info btn-sm"
                                onClick={() => copyBot(parseInt(bot.id, 10))}>Копировать
                        </button>
                        <button className="btn btn-dark btn-sm"
                                onClick={() => archiveBot(parseInt(bot.id, 10))}>Архивировать
                        </button>
                    </td>
                </tr>;
            })
        }
        </tbody>
    </table>;
}