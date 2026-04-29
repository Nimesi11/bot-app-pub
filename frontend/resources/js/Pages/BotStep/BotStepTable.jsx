
export function BotStepTable({ steps, deleteStep, editStep, linkArgument }) {

    return <>
        <table className="table">
            <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">Название блока</th>
                <th scope="col">Описание</th>
                <th scope="col">Действия</th>
            </tr>
            </thead>
            <tbody>
            {
                steps.map((step, index) => {
                    return <tr key={index}>
                        <th scope="row">{ index }</th>
                        <td>
                            <a
                                href={`/bot/${linkArgument.bot}/funnel/${linkArgument.funnel}/rule/${linkArgument.rule}/step/${step.id}/message`}
                                target={'_blank'}>{step.name}</a>
                        </td>
                        <td>{step.description}</td>
                        <td>
                            <button className="btn btn-danger btn-sm"
                                    onClick={() => deleteStep(parseInt(step.id, 10))}>Удалить
                            </button>
                            <button className="btn btn-info btn-sm"
                                    onClick={() => editStep(parseInt(step.id, 10))}>Редактировать
                            </button>

                            <a href={`/bot/${linkArgument.bot}/funnel/${linkArgument.funnel}/rule/${linkArgument.rule}/step/${step.id}/message`}
                               className="btn btn-info btn-sm createItemBtn">Добавить сообщение</a>
                        </td>
                    </tr>;
                })
            }
            </tbody>
        </table>
    </>;
}